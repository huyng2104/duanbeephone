<template>
    <article class="card">
        <img
            :src="product.image"
            :alt="product.name || 'Product'"
            class="image"
        />
        <div class="info">
            <h4>{{ product.name || "Unnamed product" }}</h4>
            <p class="price">${{ product.price ?? "-" }}</p>
            <RouterLink :to="`/products/${product.id}`" class="link"
                >View</RouterLink
            >
        </div>
    </article>
</template>

<script setup>
defineProps({
    product: {
        type: Object,
        required: true,
    },
});
</script>

<style scoped>
.card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}
.image {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.info {
    padding: 12px;
}
.price {
    color: #2563eb;
    font-weight: 600;
}
.link {
    display: inline-block;
    margin-top: 8px;
    color: #111827;
    text-decoration: none;
}
</style>
