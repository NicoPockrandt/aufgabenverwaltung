<script setup>
import { apiBasis } from '../api'
// Seite für Teilnehmer: oben die Aufgabe als PDF, darunter die eigene Antwort hochladen.
import { onMounted, ref, useTemplateRef } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import api from '../api'

const router = useRouter()
const taskId = useRoute().params.id // die Nummer aus der Adresse /aufgaben/3

const aufgabe = ref(null)
const antwort = ref(null) // was schon abgegeben wurde
const ladeFehler = ref('')

// Öffnen heißt anfangen: Der Server merkt sich beim ersten Mal die Startzeit.
async function laden() {
  try {
    const { data } = await api.post('/antworten/start', { task_id: taskId })
    aufgabe.value = data.aufgabe
    antwort.value = data.antwort
  } catch (e) {
    // Die Aufgabe gibt es nicht (mehr): Dann bleibt auf dieser Seite nichts zum Anzeigen.
    if (e.response?.status === 404) return router.replace({ name: 'fehler', params: { code: '404' } })
    ladeFehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  }
}
onMounted(laden)

// Antwort hochladen
const datei = ref(null)
const dateiFeld = useTemplateRef('dateiFeld')
const fehler = ref('')
const erfolg = ref('')
const laedt = ref(false) // sperrt den Knopf, solange hochgeladen wird

async function abgeben() {
  fehler.value = ''
  erfolg.value = ''
  laedt.value = true

  // Dateien passen nicht in JSON, dafür gibt es FormData.
  const daten = new FormData()
  daten.append('task_id', taskId)
  if (datei.value) daten.append('datei', datei.value)

  try {
    const { data } = await api.post('/antworten', daten)
    erfolg.value = data.meldung
    datei.value = null
    dateiFeld.value.value = '' // Dateifelder lassen sich nur direkt leeren
    await laden() // zeigt die neue Abgabe an
  } catch (e) {
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  } finally {
    laedt.value = false
  }
}

function zeitpunkt(wert) {
  return new Date(wert.replace(' ', 'T')).toLocaleString('de-DE', { dateStyle: 'short', timeStyle: 'short' })
}
</script>

<template>
  <section class="mx-auto my-10 flex w-full max-w-5xl flex-col gap-6 px-4">
    <router-link to="/dashboard" class="link link-primary self-start">Zurück zu deinen Aufgaben</router-link>

    <div v-if="ladeFehler" role="alert" class="alert alert-error text-base font-medium">
      <Icon icon="tabler:alert-circle" width="24" />
      <span>{{ ladeFehler }}</span>
    </div>

    <template v-if="aufgabe">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="min-w-0 text-3xl font-bold text-primary wrap-anywhere">{{ aufgabe.name }}</h1>
        <a :href="`${apiBasis}/aufgaben/pdf?id=${aufgabe.task_id}`" target="_blank" class="btn btn-outline btn-primary btn-sm text-sm">
          <Icon icon="tabler:external-link" width="18" />
          PDF in neuem Tab
        </a>
      </div>

      <iframe
        :src="`${apiBasis}/aufgaben/pdf?id=${aufgabe.task_id}`"
        title="Aufgabe als PDF"
        class="h-[75vh] w-full rounded-box border border-base-300 bg-base-200"
      ></iframe>

      <!-- DaisyUI-Komponenten: card, alert, fieldset, file-input, btn -->
      <form novalidate class="card border border-base-300 bg-base-200 shadow-xl" @submit.prevent="abgeben">
        <div class="card-body text-base gap-5">
          <h2 class="card-title">Deine Antwort</h2>

          <p v-if="antwort.answer_at" class="wrap-anywhere">
            Abgegeben am {{ zeitpunkt(antwort.answer_at) }}: <strong>{{ antwort.answer_file_name }}</strong
            ><br />
            Fehler entdeckt? Lade einfach eine neue PDF hoch, sie ersetzt die alte.
          </p>
          <p v-else class="opacity-80">Noch nichts abgegeben.</p>

          <a
            v-if="antwort.answer_at"
            :href="`${apiBasis}/antworten/pdf?id=${antwort.answer_id}`"
            target="_blank"
            class="btn btn-outline btn-primary btn-sm self-start text-sm"
          >
            <Icon icon="tabler:external-link" width="18" />
            Meine Antwort öffnen
          </a>

          <div v-if="erfolg" role="status" class="alert alert-success text-base font-medium">
            <Icon icon="tabler:circle-check" width="24" />
            <span>{{ erfolg }}</span>
          </div>
          <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
            <Icon icon="tabler:alert-circle" width="24" />
            <span>{{ fehler }}</span>
          </div>

          <div class="fieldset py-0">
            <label for="datei" class="fieldset-legend text-base">PDF-Datei (höchstens 10 MB)</label>
            <input
              id="datei"
              ref="dateiFeld"
              type="file"
              accept="application/pdf,.pdf"
              class="file-input w-full text-base"
              @change="datei = $event.target.files[0] ?? null"
            />
          </div>

          <button type="submit" class="btn btn-primary text-base self-start" :disabled="laedt">
            <span v-if="laedt" class="loading loading-spinner"></span>
            <Icon v-else icon="tabler:upload" width="20" />
            {{ antwort.answer_at ? 'Antwort ersetzen' : 'Antwort hochladen' }}
          </button>
        </div>
      </form>
    </template>
  </section>
</template>
