<template>
    <div class="app">
        <Header />
        <main class="content">
            <RouterView />
        </main>
        <Footer />
    </div>
</template>

<script setup>
import Header from "./components/layout/Header.vue";
import Footer from "./components/layout/Footer.vue";
</script>

<style scoped>
.app {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.content {
    flex: 1;
    width: 100%;
}
</style>
