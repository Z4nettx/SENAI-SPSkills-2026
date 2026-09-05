<script setup>
import { RouterLink, RouterView } from 'vue-router'
import HelloWorld from './components/HelloWorld.vue'
import Header from "@/components/Header.vue";
</script>

<template>
  <Header/>
  <RouterView />
</template>

<style scoped>
body {
  display: flex;
  width: 100%;
  height: 100%;
}

</style>
