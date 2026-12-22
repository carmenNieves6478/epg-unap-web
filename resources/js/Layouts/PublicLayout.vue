<script setup>
import SiteNavbar from '../Components/Layout/SiteNavbar.vue';
import SiteFooter from '../Components/Layout/SiteFooter.vue';
</script>

<template>
    <div class="min-h-screen flex flex-col bg-page text-main">
        <SiteNavbar />
        <main class="flex-1">
            <slot />
        </main>
        <SiteFooter />
    </div>
</template>