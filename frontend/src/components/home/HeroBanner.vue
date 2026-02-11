<template>
    <section class="hero">
        <div class="content">
            <h2>Modern Furniture for Every Space</h2>
            <p>Discover curated collections designed for comfort and style.</p>
            <RouterLink class="cta" to="/products">Shop Now</RouterLink>
        </div>
    </section>
</template>

<script setup></script>

<style scoped>
.hero {
    background: linear-gradient(135deg, #f5f3ff, #e0f2fe);
    padding: 48px 16px;
    border-radius: 16px;
}
.content {
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
}
.cta {
    display: inline-block;
    margin-top: 16px;
    padding: 10px 18px;
    background: #111827;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
}
</style>
