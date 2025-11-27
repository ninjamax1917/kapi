<script setup>
import ProductCard from './Card.vue';

const onClickAdd = () => alert('Добавлено в корзину!');

defineProps({
    items: Array
});
</script>

<template>
    <div class="grid grid-cols-4 gap-5">
        <ProductCard v-for="item in items" :tittle="item.title" :imageUrl="item.imageUrl" :price="item.price" />
    </div>
</template>



<style scoped></style>