<script setup>
import { apiBasis } from '../api'
// Adminbereich: Tabelle mit allen abgegebenen Antworten.
import { onMounted, ref } from 'vue'
import { Icon } from '@iconify/vue'
import api from '../api'
import AdminNavi from '../components/AdminNavi.vue'

const antworten = ref(null) // null = noch nicht geladen
const fehler = ref('')

// onMounted läuft einmal, sobald die Seite angezeigt wird.
onMounted(async () => {
  try {
    const { data } = await api.get('/antworten')
    antworten.value = data.antworten
  } catch (e) {
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  }
})

function zeitpunkt(wert) {
  return new Date(wert.replace(' ', 'T')).toLocaleString('de-DE', { dateStyle: 'short', timeStyle: 'short' })
}

// Aus 95 Minuten wird "1 Std. 35 Min."
function dauer(minuten) {
  const stunden = Math.floor(minuten / 60)
  return stunden > 0 ? `${stunden} Std. ${minuten % 60} Min.` : `${minuten} Min.`
}
</script>

<template>
  <section class="mx-auto my-10 flex w-full max-w-5xl flex-col gap-8 px-4">
    <h1 class="text-3xl font-bold text-primary">Abgegebene Antworten</h1>
    <AdminNavi />

    <!-- DaisyUI-Komponenten: alert, card, table, btn -->
    <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
      <Icon icon="tabler:alert-circle" width="24" />
      <span>{{ fehler }}</span>
    </div>

    <div v-else-if="antworten" class="card border border-base-300 bg-base-200 shadow-xl">
      <div class="card-body text-base">
        <p v-if="antworten.length === 0" class="opacity-80">Noch keine Antworten abgegeben.</p>
        <div v-else class="overflow-x-auto">
          <table class="table text-base">
            <thead>
              <tr>
                <th>Teilnehmer</th>
                <th>Aufgabe</th>
                <th>Abgegeben</th>
                <th>Bearbeitungszeit</th>
                <th><span class="sr-only">PDF</span></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="antwort in antworten" :key="antwort.answer_id">
                <td class="font-semibold">{{ antwort.first_name }} {{ antwort.last_name }}</td>
                <td>{{ antwort.aufgabe }}</td>
                <td class="whitespace-nowrap">{{ zeitpunkt(antwort.answer_at) }}</td>
                <td class="whitespace-nowrap">{{ dauer(antwort.minuten) }}</td>
                <td class="text-right">
                  <a
                    :href="`${apiBasis}/antworten/pdf?id=${antwort.answer_id}`"
                    target="_blank"
                    class="btn btn-primary btn-sm text-sm whitespace-nowrap"
                    :aria-label="`Antwort öffnen: ${antwort.first_name} ${antwort.last_name}, ${antwort.aufgabe}`"
                  >
                    <Icon icon="tabler:external-link" width="18" />
                    PDF öffnen
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</template>
