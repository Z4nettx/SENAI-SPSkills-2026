<script setup>

</script>

<template>
  <main>
    <div>
      <h1>Entre na EcoLife!</h1>
      <p>Insira suas credenciais para acessar sua conta.</p>
      <form action="">
        <label for="email">E-mail:</label>
        <input type="email">
        <label for="password">Senha:</label>
        <input type="password">
        <button type="submit">Enviar</button>
      </form>
    </div>
  </main>
</template>

<style scoped>
main {
  display: flex;
  width: 100%;
  height: 85vh;
  place-content: center;
  place-items: center;
}
div {
  width: 25vw;
  display: flex;
  color: var(--green);
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 80%;
  border-radius: 20px;
  text-align: center;
  padding: 1rem;
  box-shadow: 1px 1px 10px var(--lightgreen);
  form {
    width: 100%;
    height: 50%;
    align-items: center;
    input {
      width: 100%;
    }
    label {
      align-self: start;
    }
    gap: 1rem;
    display: flex;
    flex-direction: column;
  }
  button {
    padding: .3rem 1rem;
    border: none;
    border-radius: 10px;
    background: var(--yellow);
  }
}
</style>