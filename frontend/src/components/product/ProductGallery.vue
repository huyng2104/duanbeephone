<template>
    <div class="gallery">
        <img
            v-for="(src, index) in images"
            :key="index"
            :src="src"
            :alt="`Product image ${index + 1}`"
        />
        <p v-if="!images.length" class="empty">No images available.</p>
    </div>
</template>

<script setup>
defineProps({
    images: {
        type: Array,
        default: () => [],
    },
});
</script>

<style scoped>
.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
}
.gallery img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 8px;
}
.empty {
    color: #6b7280;
}
</style>
