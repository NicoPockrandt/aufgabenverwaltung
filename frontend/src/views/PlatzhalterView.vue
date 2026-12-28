<script setup>
defineProps({ titel: { type: String, required: true } })
</script>

<template>
  <section class="mx-auto max-w-md p-10 text-center">
    <h1 class="text-3xl font-bold text-primary">{{ titel }}</h1>
    <p class="mt-4">Diese Seite entsteht in Schritt 2.</p>
    <router-link to="/" class="btn btn-secondary mt-8">Zur Startseite</router-link>
  </section>
</template>
