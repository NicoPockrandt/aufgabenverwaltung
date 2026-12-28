<script setup>
import { benutzer } from '../auth'
</script>

<template>
  <!-- v-if: Beim Abmelden ist benutzer kurz null, bevor die Seite wechselt. -->
  <section v-if="benutzer" class="mx-auto my-10 w-full max-w-2xl px-4">
    <h1 class="text-3xl font-bold text-primary">Hallo {{ benutzer.first_name }}!</h1>
    <p class="mt-3">
      Du bist angemeldet als <strong>{{ benutzer.username }}</strong>
      <span class="badge badge-secondary ml-2">{{ benutzer.rolle }}</span>
    </p>
    <router-link v-if="benutzer.rolle === 'Admin'" to="/admin/aufgaben" class="btn btn-primary mt-6">
      Zur Aufgabenverwaltung
    </router-link>
    <p v-else class="mt-6 opacity-80">Hier erscheinen bald deine Aufgaben.</p>
  </section>
</template>
