<script setup>
import TheWelcome from '../components/TheWelcome.vue'
import ItemCardapio from "@/components/ItemCardapio.vue";
import {getApi} from "@/globals/fetch.js";
import {computed, onMounted, ref} from "vue";

const itensDestaque = ref([]);

onMounted(async () => {
  itensDestaque.value = await getApi();
})
const destaques = computed(() => {
  return itensDestaque.value.filter(item => item.destaque);
})
</script>

<template>
  <main>
    <section id="banner">
      <div class="texto">
        <h1>Bem-estar que nutre o corpo e respeita a <span>natureza</span></h1>
        <p>Alimentos puros, orgânicos e ecologicamente responsáveis.
          Descubra uma vida mais saudável com a seleção especial da EcoLife.
        </p>
        <RouterLink to="/cardapio">
          <button>Explorar produtos</button>
        </RouterLink>
      </div>
      <div>
        <img src="@/assets/img/produtos/Banner.png" alt="banner">
      </div>

    </section>
    <section id="destaque">
      <h1>Produtos em destaque</h1>
      <div class="slash"></div>
      <div class="grid-produtos-destaque">
        <ItemCardapio v-for="item in destaques" :produto="item"/>
      </div>
    </section>
    <section id="about">
      <div class="texto">
        <h1>Nossa história</h1>
        <div class="slash"></div>
        <p>A EcoLife surgiu em 2026, fruto do sonho de um pai e seus filhos de revolucionar o mercado de produtos
          naturais
          e veganos. Diante da dificuldade em encontrar opções realmente saudáveis e livres de substâncias químicas,
          identificamos uma lacuna preocupante: muitos produtos industrializados, amplamente consumidos, estão
          diretamente
          associados a problemas de saúde e à diminuição da qualidade de vida.

          Impulsionados pela nossa experiência em família e o desejo de oferecer algo inovador, decidimos criar uma
          empresa que integrasse saúde, sustentabilidade e responsabilidade. Cada produto que desenvolvemos é
          cuidadosamente elaborado para proporcionar benefícios reais, valorizando ingredientes naturais, processos
          artesanais e um compromisso autêntico com o bem-estar dos nossos clientes.

          Atualmente, nossa empresa representa mais do que um simples negócio; é uma verdadeira missão de vida.
          Aspiramos
          a ser um exemplo de como é possível cuidar do corpo e da mente sem comprometer o planeta, auxiliando nossos
          clientes a fazer escolhas conscientes e transformadoras.
        </p>
      </div>
      <div>
        <img src="@/assets/img/about_us.jpg" alt="">
      </div>
    </section>
  </main>
  <footer>
    <div>
      <h1>Fale com a EcoLife</h1>
      <p>Entre em contato com a equipe da EcoLife.
        Estamos prontos para ajudar você a encontrar as melhores soluções para uma vida mais saudável e sustentável.
      </p>
      <RouterLink to="/contato">
        <button>Envie uma mensagem</button>
      </RouterLink>
    </div>
  </footer>
</template>
<style scoped>
main {
  width: 100%;
  height: auto;
  display: flex;
  flex-direction: column;
}

#banner {
  height: 85vh;
  width: 100%;
  display: flex;
  padding: 1rem;
  background: linear-gradient(to right, var(--green), var(--lightgreen));
  color: #fff;

  span {
    color: var(--yellow)
  }

  button {
    padding: .5rem;
    border-radius: 10px;
    border: none;
    background: var(--yellow);

  }

  .texto {
    width: 50%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 2rem;
  }

  div:has(img) {
    width: 50%;
    height: 100%;
    display: flex;
    place-content: center;
    place-items: center;
  }

  div img {
    height: 100%;
    object-fit: cover;
    display: block;

  }
}

#destaque {
  display: flex;
  flex-direction: column;
  padding: 1rem;
  gap: 2rem;
  justify-content: center;
  height: 80vh;
  align-items: center;
}

.slash {
  height: 4px;
  width: 100px;
  background: var(--yellow);
}

.grid-produtos-destaque {
  display: grid;
  width: 80%;
  gap: 1rem;
  grid-template-columns: repeat(4, 1fr);
}

#about {
  display: flex;
  width: 100%;
  justify-content: center;
  align-items: center;
  padding: 1rem;
  height: auto;
}

#about .texto {
  width: 50%;
  height: 100%;
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

#about div:has(img) {
  width: 50%;
  height: 100%;

  img {
    width: 100%;
    height: 100%;
  }
}

footer {
  width: 100%;
  min-height: 50vh;
  justify-content: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  background: linear-gradient(to right, var(--green), var(--lightgreen));
  color: #fff;
}

footer div {
  width: 50%;
  text-align: center;
  height: 100%;
}

footer button {
  padding: .3rem;
  background: var(--yellow);
  border: none;
  border-radius: 15px;
}
</style>
