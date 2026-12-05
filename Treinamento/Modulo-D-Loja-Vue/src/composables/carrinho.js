import {computed, ref} from "vue";

export const carrinho = ref([])
export const total = computed(() => {
    return carrinho.value.reduce((acc, item) => acc + item.preco, 0)
})


