<script setup>
import {ref} from "vue";

const aparecer = ref(true)

setTimeout(() => {
  aparecer.value = false;
}, 2000)
</script>

<template>
  <div class="splash" v-show="aparecer">
    <h1>Calculando...</h1>
    <button></button>
    <div class="spinner"></div>
  </div>
</template>

<style scoped>
.splash {
  position: absolute;
  top: 0;
  left: 0;
  place-items: center;
  place-content: center;
  background: #fff;
  backdrop-filter: blur(10px);
  width: 100vw;
  height: 100vh;
  flex-direction: column;
}

button {
  position: relative;
  width: 250px;
  height: 70px;
  display: flex;
  justify-content: center;
  align-items: center;
}
button::before {
  content: "Entrando...";

}
button::after {
  content: "";
  min-width: 50px;
  min-height: 50px;
  position: absolute;
  top: 10%;
  right: 10%;
  background: transparent;
  border: 4px solid gray;
  border-top-color: #000;
  border-radius: 50%;
  animation: spin 2s linear infinite
}

.spinner {

}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}
</style>