<script setup>
import {onMounted, ref} from "vue";
import {getApi} from "@/composables/fetch.js";

const props = defineProps({
  categoria: {
    type: Object,
    required: true,
  }
})

</script>

<template>
<div class="card">
  <h2>{{categoria.nome}}</h2>
  <p>{{categoria.descricao}}</p>

</div>
</template>

<style scoped>

</style>