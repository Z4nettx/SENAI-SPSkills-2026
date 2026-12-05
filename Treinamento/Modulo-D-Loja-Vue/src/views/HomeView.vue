<script setup>
import TheWelcome from '../components/TheWelcome.vue'
import Splash from "@/components/Splash.vue";
</script>

<template>
  <splash/>
  <main>
    <RouterLink to="/products" class="btn btn-outline-warning">Produtos</RouterLink>
    <RouterLink to="/categories" class="btn btn-outline-warning">Categorias</RouterLink>

  </main>
</template>
<style>
main {
  display: flex;
  place-content: center;
  place-items: center;
  height: 100vh;
  gap: 1rem;
}

main a {
  transition: background-color .5s ease;
}
</style>
