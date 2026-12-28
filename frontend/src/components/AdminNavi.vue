<script setup>
// Wechselt zwischen den Seiten im Adminbereich. DaisyUI-Komponente: tabs (tabs-box)
import { Icon } from '@iconify/vue'

// Ein neuer Reiter braucht nur eine neue Zeile. active-class unten markiert die offene Seite.
const seiten = [
  { ziel: '/admin', name: 'Übersicht', icon: 'tabler:chart-bar' },
  { ziel: '/admin/aufgaben', name: 'Aufgaben', icon: 'tabler:file-text' },
  { ziel: '/admin/antworten', name: 'Antworten', icon: 'tabler:inbox' },
  { ziel: '/admin/benutzer', name: 'Benutzer', icon: 'tabler:users' },
]
</script>

<template>
  <nav aria-label="Adminbereich" class="tabs tabs-box self-start border border-base-300 shadow-xl">
    <router-link
      v-for="seite in seiten"
      :key="seite.ziel"
      :to="seite.ziel"
      class="tab gap-2 text-base font-semibold"
      active-class="tab-active bg-primary text-primary-content"
    >
      <Icon :icon="seite.icon" width="18" class="hidden sm:block" />
      {{ seite.name }}
    </router-link>
  </nav>
</template>
