<script setup>
import { onMounted, ref } from 'vue'
import api from '../api'
import { benutzer } from '../auth'
import AufgabenListe from '../components/AufgabenListe.vue'

const aufgaben = ref([])
const fehler = ref('')

onMounted(async () => {
  try {
    const { data } = await api.get('/aufgaben')
    aufgaben.value = data.aufgaben
  } catch (e) {
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  }
})
</script>

<template>
  <!-- v-if: Beim Abmelden ist benutzer kurz null, bevor die Seite wechselt. -->
  <section v-if="benutzer" class="mx-auto my-10 flex w-full max-w-2xl flex-col gap-6 px-4">
    <div>
      <h1 class="text-3xl font-bold text-primary">Hallo {{ benutzer.first_name }}!</h1>
      <p class="mt-3">
        Du bist angemeldet als <strong>{{ benutzer.username }}</strong>
        <span class="badge badge-secondary ml-2">{{ benutzer.rolle }}</span>
      </p>
      <router-link v-if="benutzer.rolle === 'Admin'" to="/admin/aufgaben" class="btn btn-primary mt-6">
        Zur Aufgabenverwaltung
      </router-link>
    </div>

    <!-- DaisyUI-Komponente: card -->
    <div class="card border border-base-300 bg-base-200 shadow-xl">
      <div class="card-body">
        <h2 class="card-title">Deine Aufgaben</h2>
        <AufgabenListe :aufgaben="aufgaben" :fehler="fehler" :bearbeiten="benutzer.rolle !== 'Admin'" />
      </div>
    </div>
  </section>
</template>
