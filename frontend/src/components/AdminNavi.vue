<script setup>
// Wechselt zwischen den Seiten im Adminbereich. DaisyUI-Komponente: tabs
</script>

<template>
  <nav aria-label="Adminbereich" class="tabs tabs-border">
    <router-link to="/admin/aufgaben" class="tab" active-class="tab-active">Aufgaben</router-link>
    <router-link to="/admin/antworten" class="tab" active-class="tab-active">Antworten</router-link>
  </nav>
</template>
