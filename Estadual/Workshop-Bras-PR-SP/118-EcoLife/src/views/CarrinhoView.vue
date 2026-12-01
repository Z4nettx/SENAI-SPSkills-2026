<script setup>
import {onMounted, ref} from "vue";

const itens = ref([]);
const subtotal = ref(0);
const quantidade = ref(0);
async function getCart() {
  try {
    const resp = await fetch('/cart', {
      method: 'GET'
    });
    if (!resp.ok) {
      throw new Error('Erro ao procurar o carrinho');
    }
    const carrinho = await resp.json();
    subtotal.value = carrinho.total
    itens.value = carrinho.itens;
    console.log(itens.value);
  } catch (e) {
    console.error(e);
  }
}

onMounted(() => {
  getCart();
})
</script>

<template>
  <main>
    <h1>Meu carrinho de compras</h1>
    <div class="slash"></div>
    <section v-if="itens">
      <div class="produtos">
        <table>
          <tr>
            <th>Produto</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Subtotal</th>
            <th>Ações</th>
          </tr>
          <tr v-for="item in itens">
            <td style="display:flex; align-items: center;">
              <img :src="`../../assets_prova/img/produtos/${item.produto_id}.png`" alt="" height="100">
              <p>{{ item.nome }}</p>
            </td>
            <td>{{ item.preco }}</td>
            <td><span>
            <button @click="quantidade--">-</button>
            <input type="number" name="number" id="number" :value="`${item.quantidade}`" v-model="quantidade">
            <button @click="quantidade++">+</button>
          </span></td>
            <td>{{ item.subtotal }}</td>
            <td @click="excluirDoCarrinho()">Excluir</td>
          </tr>
        </table>
      </div>
      <aside>
        <h1>Resumo do pedido</h1>
        <hr>
        <span>
          <p>Subtotal dos itens:</p> <p>{{ subtotal }}</p>
        </span>
        <span>
          <p>Frete:</p>
          <p>Grátis</p>
        </span>
        <hr>
        <span>
          <strong>Total Geral:</strong>
          <strong>R$ {{ subtotal }}</strong>
        </span>
        <span>
          <button>Finalizar Compra</button>
          <button>Continuar comprando</button>
        </span>
      </aside>
    </section>
  </main>
</template>

<style scoped>
main {
  display: flex;
  width: 100%;
  height: 85vh;
  flex-direction: column;
  align-items: center;
  background: whitesmoke;
}

.slash {
  height: 4px;
  width: 100px;
  background: var(--yellow);
}

section {
  display: flex;
  width: 100%;
  height: 100%;
  padding: 1rem;
  gap: 1rem;

  .produtos {
    padding: 1rem;
    width: 70%;
    height: 100%;
    background: white;
    border-radius: 15px;

    table {
      width: 100%;
      text-align: center;
    }
  }

  aside {
    width: 30%;
    background: white;
    border-radius: 15px;
    height: 100%;
    padding: 1.5rem;

    h1 {
      color: var(--green);
    }

    span {
      display: flex;
      align-items: center;
      width: 100%;
      padding: .5rem;
      justify-content: space-between;
      text-align: right;
    }

    span:has(button) {
      display: flex;
      flex-direction: column;
      gap: .2rem;

      button {
        width: 100%;
        height: 8vh;
        border: none;
        border-radius: 10px;
        font-weight: bold;
      }

      button:nth-child(1) {
        background: var(--lightgreen);
      }

      button:nth-child(2) {
        background: var(--yellow);
      }
    }
  }
}
</style>