<script setup>
defineProps({
  produto: {
    type: Object,
    required: true,
  }
})
</script>

<template>
<div class="card-produto">
  <img :src="`../../assets_prova/img/produtos/${produto.id}.png`" alt="" height="100">
  <h1>{{produto.nome}}</h1>
  <p id="preco">Preço: R${{produto.preco.toFixed(2)}}</p>
  <RouterLink :to="`/produto/${produto.id}`"><button>Ver produto</button></RouterLink>
</div>
</template>

<style scoped>
.card-produto {
  font-family: system-ui;
  border-radius: 20px;
  border: 2px solid rgba(0, 0, 0, .5);
  width: 100%;
  height: 100%;
  font-size: clamp(.7rem, .9rem, 1.2rem);
  display: flex;
  flex-direction: column;
  align-items: center;
  min-height: max-content;
  #preco {
    font-weight: 900;
    color: var(--green);
  }
}
</style>