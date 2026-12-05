import {createRouter, createWebHashHistory, createWebHistory} from 'vue-router'
import HomeView from '../views/HomeView.vue'
import ProductsView from "@/views/ProductsView.vue";
import ProductView from "@/views/ProductView.vue";
import CategoriesView from "@/views/CategoriesView.vue";
import CarrinhoView from "@/views/CarrinhoView.vue";

const router = createRouter({
  history: createWebHashHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/products',
      name: 'products',
      component: ProductsView,
    },
    {
      path: '/product/:id',
      name: 'product',
      props: true,
      component: ProductView,
    },
    {
      path: '/categories',
      name: 'categories',
      props: true,
      component: CategoriesView,
    },
    {
      path: '/cart',
      name: 'cart',
      component: CarrinhoView,
    },

  ],
})

export default router
