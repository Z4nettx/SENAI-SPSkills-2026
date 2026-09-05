<script setup>
import {onMounted, ref} from "vue";
import ItemCardapio from "@/components/ItemCardapio.vue";
import {getApi} from "@/globals/fetch.js";
const itens = ref([]);

onMounted(async () => {
  itens.value = await getApi();
})
</script>

<template>
  <h1>Cardapio</h1>
  <main>
    <div class="grid-produtos">
      <ItemCardapio v-for="item in itens" :key="item.id" :produto="item"/>
    </div>
  </main>
</template>

<style scoped>
.grid-produtos {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  place-items: center;
  place-content: center;
  gap: clamp(1rem, 3rem, 3rem);
  padding: 1rem;
  width: 80%;
  height: 100%;
}
main {
  display: flex;
  width: 100%;
  height: 100%;
  place-content: center;
  place-items: center;
}
</style>