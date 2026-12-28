<script setup>
// Startseite nach dem Login: Begrüßung und Aufgabenliste, für Admins der Weg in den Adminbereich.
import { onMounted, ref } from 'vue'
import { Icon } from '@iconify/vue'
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
        <!-- DaisyUI-Komponente: badge, Farbe und Icon je nach Rolle -->
        <span
          class="badge badge-outline badge-lg ml-2 gap-1.5 border-2 text-base font-bold text-base-content"
          :class="benutzer.rolle === 'Admin' ? 'border-primary bg-primary/20' : 'border-secondary bg-secondary/20'"
        >
          <Icon :icon="benutzer.rolle === 'Admin' ? 'tabler:shield-check-filled' : 'tabler:user-filled'" width="20" />
          {{ benutzer.rolle }}
        </span>
      </p>
      <router-link v-if="benutzer.rolle === 'Admin'" to="/admin" class="btn btn-primary text-base mt-6">
        Zum Adminbereich
      </router-link>
    </div>

    <!-- DaisyUI-Komponente: card -->
    <div class="card border border-base-300 bg-base-200 shadow-xl">
      <div class="card-body text-base">
        <h2 class="card-title">Deine Aufgaben</h2>
        <AufgabenListe :aufgaben="aufgaben" :fehler="fehler" :bearbeiten="benutzer.rolle !== 'Admin'" />
      </div>
    </div>
  </section>
</template>
