<script setup>
import {ref} from "vue";
import {carrinho, total} from "@/composables/carrinho.js";
import CardProduto from "@/components/CardProduto.vue";



const handleRemover = (item) => {
  carrinho.value = carrinho.value.filter(i => i.id !== item.id);
}
</script>

<template>
  <h1 v-teste>Carrinho</h1>
  <p>Valor do carrinho: R${{ total.toFixed(2) }}</p>
  <CardProduto v-for="item in carrinho" :key="item.id" :produto="item">
    <button class="btn btn-primary" @click.prevent="handleRemover(item)">Remover do carrinho</button>
  </CardProduto>
  <RouterLink to="/products">Voltar para produtos</RouterLink>
</template>

<style scoped>

</style>