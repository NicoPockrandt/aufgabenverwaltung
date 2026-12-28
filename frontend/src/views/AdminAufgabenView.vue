<script setup>
// Adminbereich: Aufgaben anlegen, umbenennen und löschen.
import { onMounted, ref, useTemplateRef } from 'vue'
import { Icon } from '@iconify/vue'
import api from '../api'
import AdminNavi from '../components/AdminNavi.vue'
import AufgabenListe from '../components/AufgabenListe.vue'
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
const dateiFeld = useTemplateRef('dateiFeld') // direkter Zugriff auf das Eingabefeld im Template
const felder = ref({}) // Fehlermeldungen pro Feld
const fehler = ref('') // allgemeine Fehlermeldung
const erfolg = ref('')
const laedt = ref(false) // sperrt die Knöpfe, solange eine Anfrage läuft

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

// Umbenennen und Löschen laufen über ein Dialogfenster.
const umbenennenDialog = useTemplateRef('umbenennenDialog')
const loeschenDialog = useTemplateRef('loeschenDialog')
const ausgewaehlt = ref(null) // die Aufgabe, um die es im Dialog geht
const neuerName = ref('')
const dialogFehler = ref('')

function dialogOeffnen(dialog, aufgabe) {
  ausgewaehlt.value = aufgabe
  neuerName.value = aufgabe.name
  dialogFehler.value = ''
  dialog.showModal()
}

// Führt die Anfrage aus und schließt den Dialog, wenn alles geklappt hat.
// anfrage ist eine Funktion, damit Umbenennen und Löschen denselben Ablauf nutzen können.
async function ausfuehren(dialog, anfrage) {
  dialogFehler.value = ''
  laedt.value = true
  try {
    await anfrage()
    dialog.close()
    await laden()
  } catch (e) {
    dialogFehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  } finally {
    laedt.value = false
  }
}

function umbenennen() {
  const daten = { task_id: String(ausgewaehlt.value.task_id), name: neuerName.value }
  ausfuehren(umbenennenDialog.value, () => api.patch('/aufgaben', daten))
}

function loeschen() {
  ausfuehren(loeschenDialog.value, () => api.delete('/aufgaben', { params: { id: ausgewaehlt.value.task_id } }))
}
</script>

<template>
  <section class="mx-auto my-10 flex w-full max-w-5xl flex-col gap-8 px-4">
    <h1 class="text-3xl font-bold text-primary">Aufgabenverwaltung</h1>
    <AdminNavi />

    <div class="grid items-start gap-8 lg:grid-cols-[2fr_3fr]">
      <!-- DaisyUI-Komponenten: aura, card, alert, fieldset, file-input, btn -->
      <!-- aura-dual: zwei grüne Lichtstreifen in der Textfarbe, zeigt "hier kannst du etwas erstellen" -->
      <div class="aura aura-dual aura-xl block text-green-500">
        <form novalidate class="card bg-base-200 text-base-content" @submit.prevent="hochladen">
          <div class="card-body text-base gap-5">
            <h2 class="card-title">Neue Aufgabe</h2>

            <div v-if="erfolg" role="status" class="alert alert-success text-base font-medium">
              <Icon icon="tabler:circle-check" width="24" />
              <span>{{ erfolg }}</span>
            </div>
            <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
              <Icon icon="tabler:alert-circle" width="24" />
              <span>{{ fehler }}</span>
            </div>

            <FormFeld v-model="name" label="Name der Aufgabe" icon="tabler:file-text" :fehler="felder.name" />

            <div class="fieldset py-0">
              <label for="datei" class="fieldset-legend text-base">PDF-Datei (höchstens 10 MB)</label>
              <input
                id="datei"
                ref="dateiFeld"
                type="file"
                accept="application/pdf,.pdf"
                class="file-input w-full text-base"
                :class="{ 'file-input-error': felder.datei }"
                :aria-invalid="Boolean(felder.datei)"
                aria-describedby="datei-fehler"
                @change="datei = $event.target.files[0] ?? null"
              />
              <p id="datei-fehler" class="fehlertext text-base">{{ felder.datei }}</p>
            </div>

            <button type="submit" class="btn btn-primary text-base btn-block" :disabled="laedt">
              <span v-if="laedt" class="loading loading-spinner"></span>
              <Icon v-else icon="tabler:upload" width="20" />
              Aufgabe hochladen
            </button>
          </div>
        </form>
      </div>

      <div class="card border border-base-300 bg-base-200 shadow-xl">
        <div class="card-body text-base">
          <h2 class="card-title">Alle Aufgaben</h2>
          <AufgabenListe
            :aufgaben="aufgaben"
            :fehler="listenFehler"
            verwalten
            @umbenennen="dialogOeffnen(umbenennenDialog, $event)"
            @loeschen="dialogOeffnen(loeschenDialog, $event)"
          />
        </div>
      </div>
    </div>

    <!-- DaisyUI-Komponente: modal -->
    <dialog ref="umbenennenDialog" class="modal" aria-labelledby="umbenennen-titel">
      <form novalidate class="modal-box flex flex-col gap-5" @submit.prevent="umbenennen">
        <h2 id="umbenennen-titel" class="text-lg font-bold">Aufgabe umbenennen</h2>
        <FormFeld v-model="neuerName" label="Neuer Name" icon="tabler:file-text" :fehler="dialogFehler" />
        <div class="modal-action mt-0">
          <button type="button" class="btn text-base" @click="umbenennenDialog.close()">Abbrechen</button>
          <button type="submit" class="btn btn-primary text-base" :disabled="laedt">Speichern</button>
        </div>
      </form>
    </dialog>

    <dialog ref="loeschenDialog" class="modal" aria-labelledby="loeschen-titel">
      <div class="modal-box flex flex-col gap-5">
        <h2 id="loeschen-titel" class="text-lg font-bold">Aufgabe löschen?</h2>
        <p class="wrap-anywhere">
          <strong>{{ ausgewaehlt?.name }}</strong> und alle dazu abgegebenen Antworten werden endgültig gelöscht.
        </p>
        <div v-if="dialogFehler" role="alert" class="alert alert-error text-base font-medium">
          <Icon icon="tabler:alert-circle" width="24" />
          <span>{{ dialogFehler }}</span>
        </div>
        <div class="modal-action mt-0">
          <button type="button" class="btn text-base" @click="loeschenDialog.close()">Abbrechen</button>
          <button type="button" class="btn btn-error text-base" :disabled="laedt" @click="loeschen">Endgültig löschen</button>
        </div>
      </div>
    </dialog>
  </section>
</template>
