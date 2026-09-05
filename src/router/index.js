import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import ContatoView from "@/views/ContatoView.vue";
import CardapioView from "@/views/CardapioView.vue";
import LoginView from "@/views/LoginView.vue";
import ProdutoShowView from "@/views/ProdutoShowView.vue";
import CarrinhoView from "@/views/CarrinhoView.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/contato',
      name: 'contato',
      component: ContatoView,
    },
    {
      path: '/cardapio',
      name: 'cardapio',
      component: CardapioView,
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
    },
    {
      path: '/produto/:id',
      name: 'produto-show',
      component: ProdutoShowView,
      props: true,
    },
    {
      path: '/carrinho',
      name: 'carrinho',
      component: CarrinhoView,
    },
  ],
})

export default router
