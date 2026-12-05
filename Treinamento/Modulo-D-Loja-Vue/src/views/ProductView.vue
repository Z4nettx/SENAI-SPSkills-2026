<script setup>
import {onMounted, ref} from "vue";
import {getApi} from "@/composables/fetch.js";

const props = defineProps({
  id: {
    type: [String, Number],
    required: true,
  }
})
const id = Number(props.id)
const produto = ref(null)
onMounted(async () => {
  const dados = await getApi('/118_modulo_d/products.json')
  produto.value = dados.produtos.find(p => p.id === id);
  console.log(produto.value);
})
</script>

<template>
  <h1>{{ produto?.nome }}</h1>
  <p>Preço <strong>R${{ produto?.preco.toFixed(2) }}</strong></p>

</template>

<style scoped>

</style>