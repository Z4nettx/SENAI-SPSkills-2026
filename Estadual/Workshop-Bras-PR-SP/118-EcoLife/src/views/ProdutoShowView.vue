<script setup>
import {onMounted, ref, defineProps} from "vue";
import {getApi} from "@/globals/fetch.js";

const props = defineProps({
  id: {
    type: [Number, String],
    required: true,
  }
});
const quantidade = ref(0);
const produto = ref(null);
onMounted(async () => {
  const produtos = await getApi();
  const targetId = Number(props.id);
  produto.value = produtos.find(item => item.id === targetId);
});

async function addCart() {
  try {
    const resp = await fetch('/cart', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        produto_id: Number(props.id),
        quantidade: Number(quantidade.value),
      })
    })
    if (!resp.ok) {
      throw new Error('Falha ao adicionar o produto no carrinho');
    }
    const json = await resp.json()
    console.log(json);
  } catch (e) {
    console.error(e)
  }
}

</script>

<template>
  <main>
    <section>
      <div class="div-img">
        <img :src="`/src/assets/img/produtos/${produto?.id}.png`" alt="">
      </div>
      <div class="details">
        <h1>{{ produto?.nome }}</h1>
        <strong>R${{ produto?.preco?.toFixed(2) }}</strong>
        <p>{{ produto?.nome }}</p>
        <p>{{ produto?.descricao }}</p>
        <p>Estoque disponível: {{ produto?.estoque }} unidades</p>
        <span>
          <span>
            <button @click="quantidade--">-</button>
            <input type="number" name="number" id="number" v-model="quantidade">
            <button @click="quantidade++">+</button>
          </span>
          <button @click="addCart()">Adicionar ao carrinho</button>
        </span>
      </div>
    </section>
  </main>
</template>

<style scoped>
main {
  padding: 1rem;
  display: flex;
  width: 100%;
  height: 85vh;
  background: whitesmoke;
}

section {
  display: flex;
  width: 100%;
  height: 100%;
  padding: 1rem;
}

section .div-img {
  width: 50%;
  height: 100%;
  display: flex;
  place-content: center;
  place-items: center;

  img {
    height: 100%;
    background: whitesmoke;
    border-radius: 20px;
    border: 1px solid var(--green);
    display: block;
  }
}

section .details {
  width: 50%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 1rem;
}
</style>