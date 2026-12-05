<script setup>
import {getApi} from "@/composables/fetch.js";
import {onMounted, ref} from "vue";
import CardCategoria from "@/components/CardCategoria.vue";

const categorias = ref([])
onMounted(async () => {
  const dados = await getApi('products.json')
  categorias.value = dados.categorias
})
</script>

<template>
  <header>
    <h1>Categorias</h1>
  </header>
  <main>
    <section>
      <div class="grid-categorias">
        <CardCategoria v-for="categoria in categorias" :categoria="categoria" />
      </div>
    </section>
  </main>
</template>

<style scoped>

</style>