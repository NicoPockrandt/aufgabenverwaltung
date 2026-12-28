<script setup>
// Kopfzeile auf jeder Seite: Logo, Hell/Dunkel und Logout (nur wenn jemand angemeldet ist).
import { useRouter } from 'vue-router'
import { abmelden, benutzer } from '../auth'
import ThemeController from './ThemeController.vue'

const router = useRouter()

async function logout() {
  await abmelden()
  router.push({ name: 'home' })
}
</script>

<template>
  <header class="border-b border-base-content bg-base-100">
    <nav class="flex items-center justify-between gap-3 px-4 py-3">
      <router-link to="/" class="flex items-center gap-3 text-lg font-semibold">
        <img src="/favicon.svg" alt="" class="h-10 w-10" />
        Digitale Aufgabenverwaltung
      </router-link>
      <div class="flex items-center gap-2">
        <ThemeController />
        <button v-if="benutzer" type="button" class="btn btn-outline btn-error text-base" @click="logout">
          Logout
        </button>
      </div>
    </nav>
  </header>
</template>
