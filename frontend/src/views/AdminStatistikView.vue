<script setup>
// Adminbereich: Startseite mit den wichtigsten Zahlen. Jede Kachel führt zur passenden Seite.
import { onMounted, ref } from 'vue'
import { Icon } from '@iconify/vue'
import api from '../api'
import AdminNavi from '../components/AdminNavi.vue'

const zahlen = ref(null) // null = noch nicht geladen
const fehler = ref('')

// onMounted läuft einmal, sobald die Seite angezeigt wird.
onMounted(async () => {
  try {
    const { data } = await api.get('/statistik')
    zahlen.value = data
  } catch (e) {
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  }
})
</script>

<template>
  <section class="mx-auto my-10 flex w-full max-w-5xl flex-col gap-8 px-4">
    <h1 class="text-3xl font-bold text-primary">Übersicht</h1>
    <AdminNavi />

    <!-- DaisyUI-Komponenten: alert, stats -->
    <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
      <Icon icon="tabler:alert-circle" width="24" />
      <span>{{ fehler }}</span>
    </div>

    <div v-else-if="zahlen" class="stats stats-vertical border border-base-300 bg-base-200 shadow-xl md:stats-horizontal">
      <router-link to="/admin/aufgaben" class="stat hover:bg-base-300">
        <div class="stat-figure text-primary"><Icon icon="tabler:file-text" width="40" /></div>
        <div class="stat-title text-xl font-bold text-primary">Aufgaben</div>
        <div class="stat-value text-4xl text-primary">{{ zahlen.aufgaben }}</div>
        <div class="stat-desc text-lg text-base-content/80">angelegt</div>
      </router-link>
      <router-link to="/admin/antworten" class="stat hover:bg-base-300">
        <div class="stat-figure text-secondary"><Icon icon="tabler:inbox" width="40" /></div>
        <div class="stat-title text-xl font-bold text-secondary">Antworten</div>
        <div class="stat-value text-4xl text-secondary">{{ zahlen.antworten }}</div>
        <div class="stat-desc text-lg text-base-content/80">abgegeben</div>
      </router-link>
      <router-link to="/admin/benutzer" class="stat hover:bg-base-300">
        <div class="stat-figure text-accent"><Icon icon="tabler:users" width="40" /></div>
        <div class="stat-title text-xl font-bold text-accent">Benutzer</div>
        <div class="stat-value text-4xl text-accent">{{ zahlen.teilnehmer + zahlen.admins }}</div>
        <div class="stat-desc text-lg text-base-content/80">{{ zahlen.teilnehmer }} Teilnehmer, {{ zahlen.admins }} {{ zahlen.admins === 1 ? 'Admin' : 'Admins' }}</div>
      </router-link>
    </div>
  </section>
</template>
