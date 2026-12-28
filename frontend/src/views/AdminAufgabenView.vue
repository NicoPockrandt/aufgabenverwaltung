<script setup>
import { onMounted, ref, useTemplateRef } from 'vue'
import { Icon } from '@iconify/vue'
import api from '../api'
import FormFeld from '../components/FormFeld.vue'

// Liste
const aufgaben = ref([])
const listenFehler = ref('')

async function laden() {
  try {
    const { data } = await api.get('/aufgaben')
    aufgaben.value = data.aufgaben
    listenFehler.value = ''
  } catch (e) {
    listenFehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  }
}
onMounted(laden)

// Formular
const name = ref('')
const datei = ref(null)
const dateiFeld = useTemplateRef('dateiFeld')
const felder = ref({})
const fehler = ref('')
const erfolg = ref('')
const laedt = ref(false)

async function hochladen() {
  felder.value = {}
  fehler.value = ''
  erfolg.value = ''
  laedt.value = true

  // Dateien passen nicht in JSON, dafür gibt es FormData.
  const daten = new FormData()
  daten.append('name', name.value)
  if (datei.value) daten.append('datei', datei.value)

  try {
    const { data } = await api.post('/aufgaben', daten)
    erfolg.value = data.meldung
    name.value = ''
    datei.value = null
    dateiFeld.value.value = '' // Dateifelder lassen sich nur direkt leeren
    await laden()
  } catch (e) {
    felder.value = e.response?.data?.felder ?? {}
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  } finally {
    laedt.value = false
  }
}

function datum(wert) {
  return new Date(wert.replace(' ', 'T')).toLocaleDateString('de-DE')
}
</script>

<template>
  <section class="mx-auto my-10 flex w-full max-w-5xl flex-col gap-8 px-4">
    <h1 class="text-3xl font-bold text-primary">Aufgabenverwaltung</h1>

    <div class="grid items-start gap-8 lg:grid-cols-[2fr_3fr]">
      <!-- DaisyUI-Komponenten: aura, card, alert, fieldset, file-input, btn, list -->
      <!-- aura-dual: zwei grüne Lichtstreifen in der Textfarbe, zeigt "hier kannst du etwas erstellen" -->
      <div class="aura aura-dual aura-xl block text-green-500">
        <form novalidate class="card bg-base-200 text-base-content" @submit.prevent="hochladen">
          <div class="card-body gap-5">
            <h2 class="card-title">Neue Aufgabe</h2>

            <div v-if="erfolg" role="status" class="alert alert-info">
              <Icon icon="tabler:circle-check" width="24" />
              <span>{{ erfolg }}</span>
            </div>
            <div v-if="fehler" role="alert" class="alert alert-error">
              <Icon icon="tabler:alert-circle" width="24" />
              <span>{{ fehler }}</span>
            </div>

            <FormFeld v-model="name" label="Name der Aufgabe" icon="tabler:file-text" :fehler="felder.name" />

            <div class="fieldset py-0">
              <label for="datei" class="fieldset-legend text-sm">PDF-Datei (höchstens 10 MB)</label>
              <input
                id="datei"
                ref="dateiFeld"
                type="file"
                accept="application/pdf,.pdf"
                class="file-input w-full"
                :class="{ 'file-input-error': felder.datei }"
                :aria-invalid="Boolean(felder.datei)"
                aria-describedby="datei-fehler"
                @change="datei = $event.target.files[0] ?? null"
              />
              <p id="datei-fehler" class="fehlertext text-sm">{{ felder.datei }}</p>
            </div>

            <button type="submit" class="btn btn-primary btn-block" :disabled="laedt">
              <span v-if="laedt" class="loading loading-spinner"></span>
              <Icon v-else icon="tabler:upload" width="20" />
              Aufgabe hochladen
            </button>
          </div>
        </form>
      </div>

      <div class="card border border-base-300 bg-base-200 shadow-xl">
        <div class="card-body">
          <h2 class="card-title">Alle Aufgaben</h2>
          <div v-if="listenFehler" role="alert" class="alert alert-error">
            <Icon icon="tabler:alert-circle" width="24" />
            <span>{{ listenFehler }}</span>
          </div>
          <p v-else-if="aufgaben.length === 0" class="opacity-80">Noch keine Aufgaben angelegt.</p>
          <ul v-else class="list">
            <li v-for="aufgabe in aufgaben" :key="aufgabe.task_id" class="list-row items-center px-0">
              <Icon icon="tabler:file-text" width="28" class="text-primary" />
              <div class="min-w-0">
                <p class="font-semibold wrap-anywhere">{{ aufgabe.name }}</p>
                <p class="text-sm opacity-80 wrap-anywhere">
                  {{ aufgabe.file_name }} · {{ datum(aufgabe.uploaded_at) }}
                </p>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</template>
