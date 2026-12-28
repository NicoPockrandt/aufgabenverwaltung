<script setup>
import NavBar from './components/NavBar.vue'
import FooterBar from './components/FooterBar.vue'
</script>

<template>
  <div class="flex min-h-screen flex-col bg-base-100 text-base-content">
    <NavBar />
    <!-- Hier zeigt der Router die passende View an. -->
    <main class="flex-1">
      <router-view />
    </main>
    <FooterBar />
  </div>
</template>
