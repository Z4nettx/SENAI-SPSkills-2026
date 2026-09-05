<script setup>

</script>

<template>
  <header>
    <RouterLink to="/"><img src="../../assets_prova/img/ecolife-logo.png" alt="" height="100"></RouterLink>
    <nav>
      <ul>
        <li><RouterLink to="/cardapio">Cardapio</RouterLink></li>
        <li><a href="/#about">Quem somos</a></li>
        <li><RouterLink to="/contato">Contato</RouterLink></li>
      </ul>
    </nav>
    <span>
      <RouterLink to="/carrinho"><img src="@/assets/img/icon/cart.png" alt="carrinho"></RouterLink>
      <RouterLink to="/login"><button>Fazer Login</button></RouterLink>
      </span>
  </header>
</template>

<style scoped>
header {
  display: flex;
  justify-content: space-between;
  padding: 1rem;
  align-items: center;
  height: 15vh;
  background: linear-gradient(to right, var(--green) 60%, var(--lightgreen));
}
header ul {
  list-style: none;
  display: flex;
  gap: 1rem;
}
header ul a {
  text-decoration: none;
  color: var(--yellow)
}
header span {
  height: 100%;
  display: flex;
  align-items: center;
  gap: 2rem;
  a {
    height: 100%;
  }
  img {
    height: 100%;
  }
}
header span button {
  border: none;
  background: var(--yellow);
  padding: .4rem 1rem;
  border-radius: 10px;
}
</style>