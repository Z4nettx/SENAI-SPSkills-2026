<script setup>
import {onMounted, ref} from "vue";
import {getApi} from "@/composables/fetch.js";
import {carrinho} from "@/composables/carrinho.js";
import router from "@/router/index.js";

const props = defineProps({
  produto: {
    type: Object,
    required: true,
  }
});
const categoria = ref([])
onMounted(async () => {
  const dados = await getApi('products.json');
  categoria.value = dados.categorias
  categoria.value = categoria.value.find(c => c.id === props.produto.categoria_id);
})

</script>

<template>
  <div class="fs-6 p-3 d-flex flex-column justify-content-between">
    <h1 class="fs-3">{{ produto.nome }}</h1>
    <p><strong>R${{ produto.preco.toFixed(2) }}</strong></p>
    <p>Categoria: {{ categoria.nome }}</p>
    <slot></slot>
  </div>
</template>

<style scoped>

</style>