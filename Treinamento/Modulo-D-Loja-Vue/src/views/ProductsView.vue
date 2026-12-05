<script setup>

import CardProduto from "@/components/CardProduto.vue";
import {computed, onMounted, ref} from "vue";
import {getApi} from "@/composables/fetch.js";
import {carrinho, total} from "@/composables/carrinho.js";
import router from "@/router/index.js";

const categorias = ref([])
const searchCat = ref([]);
const produtos = ref([])
onMounted(async () => {
  const dados = await getApi('products.json')
  categorias.value = dados.categorias
  produtos.value = dados.produtos;
})
const busca = ref("")
const categoriaId = ref(0)
const ordenacao = ref("");
const handleCategorias = (e) => {
  categoriaId.value = Number(e.target.value);
}
const handleSort = (value) => {
  ordenacao.value = value;
}
const produtosFiltrados = computed(() => {
  if (categoriaId.value !== 0 && busca.value !== "" && ordenacao.value !== "") {
    if (ordenacao.value === "baratos") {
      produtos.value.filter(p => p.nome.toLowerCase().includes(busca.value) && p.categoria_id === categoriaId.value);
      produtos.value.sort((a, b) => {
        return a.preco - b.preco
      })
    } else if (ordenacao.value === "caros") {
      produtos.value.filter(p => p.nome.toLowerCase().includes(busca.value) && p.categoria_id === categoriaId.value);
      produtos.value.sort((a, b) => {
        return a.preco > b.preco ? -1 : 1;
      })
    }
  }
  if (categoriaId.value !== 0 && busca.value !== "") {
    return produtos.value.filter(p => p.categoria_id === categoriaId.value && p.nome.toLowerCase().includes(busca.value))
  } else if (categoriaId.value !== 0) {
    return produtos.value.filter(p => p.categoria_id === categoriaId.value)
  } else if (busca.value !== "") {
    searchCat.value = categorias.value.find(c => c.nome.toLowerCase().includes(busca.value))
    return produtos.value.filter(p => p.nome.toLowerCase().includes(busca.value) || p.categoria_id === searchCat.value.id)
  } else if (ordenacao.value !== "") {
    if (ordenacao.value === 'baratos') {
      return produtos.value.sort((a, b) => {
        return a.preco - b.preco;
      })
    } else if (ordenacao.value === 'caros') {
      return produtos.value.sort((a, b) => {
        return a.preco > b.preco ? -1 : 1;
      })
    }
  } else {
    return produtos.value;
  }
})

function handleCarrinho(produto) {
  carrinho.value.push({
    'id': produto.id,
    'nome': produto.nome,
    'preco': produto.preco,
    'categoria_id': produto.categoria_id
  })
  router.push('/cart')
}
</script>

<template>
  <header class="p-3">
    <h1>Catálogo de produtos</h1>
    <div class="d-flex gap-3 flex-wrap align-items-center">
      <div class="form-group">
        <label for="search">Buscar:</label>
        <input type="search" v-model="busca" placeholder="pesquise seu produto aqui" id="search"
               class="form-control">
      </div>
      <div class="form-group gap-3 w-50 d-flex align-items-center w-100">
        <label for="">Categorias:</label>
        <button value="0" class="btn btn-warning" @click.prevent="handleCategorias">Todas</button>
        <button value="1" class="btn btn-warning" @click.prevent="handleCategorias">Eletrônicos</button>
        <button value="2" class="btn btn-warning" @click.prevent="handleCategorias">Vestuário</button>
        <button value="3" class="btn btn-warning" @click.prevent="handleCategorias">Casa e Cozinha</button>
        <button value="4" class="btn btn-warning" @click.prevent="handleCategorias">Esportes e Lazer</button>
        <button value="5" class="btn btn-warning" @click.prevent="handleCategorias">Livros</button>
      </div>
      <div class="form-group d-flex align-items-center gap-3">
        <label for="">Ordene por:</label>
        <button class="btn btn-primary" @click.prevent="handleSort('baratos')">Mais baratos</button>
        <button class="btn btn-primary" @click.prevent="handleSort('caros')">Mais caros</button>
      </div>
    </div>
    <div class="d-flex gap-2 flex-column alert alert-warning col-4 m-3 p-3">
      <label for="">Você tem <strong>{{ carrinho.length }}</strong> produtos no seu carrinho</label>
      <label for="">Valor do seu carrinho: <strong>R${{ total.toFixed(2) }}</strong></label>
    </div>
  </header>
  <div class="grid-produtos">
    <CardProduto v-for="produto in produtosFiltrados" :key="produto.id" :produto="produto" class="card">
      <RouterLink :to="`/product/${produto.id}`" class="btn btn-primary">Ver produto</RouterLink>
      <button @click.prevent="handleCarrinho(produto)">Colocar no carrinho</button>
    </CardProduto>
  </div>
</template>

<style scoped>
.grid-produtos {
  display: grid;
  grid-template-rows: repeat(3, 250px);
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  padding: 2rem;
}
</style>