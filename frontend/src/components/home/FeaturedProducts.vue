<template>
    <section class="featured">
        <h3>Featured Products</h3>
        <div class="grid">
            <ProductCard
                v-for="product in products"
                :key="product.id"
                :product="product"
            />
            <p v-if="!products.length" class="empty">
                No featured products yet.
            </p>
        </div>
    </section>
</template>

<script setup>
import ProductCard from "../product/ProductCard.vue";

defineProps({
    products: {
        type: Array,
        default: () => [],
    },
});
</script>

<style scoped>
.featured {
    margin-top: 32px;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
}
.empty {
    color: #6b7280;
}
</style>
