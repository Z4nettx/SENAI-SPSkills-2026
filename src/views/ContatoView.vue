<script setup>

</script>

<template>
  <main>
      <div class="div-img"><img src="@/assets/img/mapa.png" alt=""></div>
      <div class="div-texto">
        <h1>Entre em contato</h1>
        <p>Ficou alguma dúvida? Entre em contato, queremos te ouvir</p>
        <form action="">
          <label for="nome">Nome</label>
          <input type="text" id="nome">
          <label for="email">E-mail</label>
          <input type="email" id="email">
          <label for="mensagem">Mensagem</label>
          <textarea name="mensagem" id="mensagem" cols="30"></textarea>
          <button>Enviar</button>
        </form>
      </div>
  </main>
</template>

<style scoped>
main {
  display: flex;
  padding: 2rem;
  align-items: center;
  height: 85vh;
  color: var(--green);
}
main > div {
  width: 50%;
  height: 100%;
  img {
    height: 100%;
  }
}
main div:has(form) {
  width: 50%;
  height: 100%;
  display: flex;
  flex-direction: column;
  form {
    align-items: start;
    display: flex;
    flex-direction: column;
    gap: .3rem;
    input {
      height: 7vh;
      width: 100%;
      border-radius: 5px;
      border: 1px solid var(--lightgreen);
    }
    textarea {
      height: 20vh;
      width: 100%;
      border-radius: 5px;
      border: 1px solid var(--lightgreen);
    }
    button {
      border: none;
      border-radius: 10px;
      background: var(--green);
      color: #fff;
      width: 18vw;
      height: 8vh;
    }
  }
}
</style>