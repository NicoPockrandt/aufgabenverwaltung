<script setup>
// Neues Konto anlegen. Nach Erfolg erscheint statt des Formulars der Knopf zum Login.
import { reactive, ref } from 'vue'
import { Icon } from '@iconify/vue'
import api from '../api'
import FormFeld from '../components/FormFeld.vue'

// reactive hält alle Eingaben in einem Objekt zusammen.
const form = reactive({
  vorname: '',
  nachname: '',
  username: '',
  email: '',
  emailWiederholen: '',
  passwort: '',
  passwortWiederholen: '',
})

const felder = ref({}) // Fehlermeldungen pro Feld
const fehler = ref('') // allgemeine Fehlermeldung
const erfolg = ref('')
const laedt = ref(false) // sperrt den Knopf, solange die Anfrage läuft

async function absenden() {
  felder.value = {}
  fehler.value = ''

  // Tippfehler fangen wir direkt hier ab. Alles andere prüft der Server,
  // denn Prüfungen im Browser kann man umgehen.
  if (form.email !== form.emailWiederholen) {
    felder.value.emailWiederholen = 'Die E-Mail-Adressen stimmen nicht überein.'
  }
  if (form.passwort !== form.passwortWiederholen) {
    felder.value.passwortWiederholen = 'Die Passwörter stimmen nicht überein.'
  }
  if (Object.keys(felder.value).length > 0) return

  laedt.value = true
  try {
    const { data } = await api.post('/register', {
      vorname: form.vorname,
      nachname: form.nachname,
      username: form.username,
      email: form.email,
      passwort: form.passwort,
    })
    erfolg.value = data.meldung
  } catch (e) {
    // Axios wirft bei Statuscodes wie 422 oder 500 einen Fehler.
    felder.value = e.response?.data?.felder ?? {}
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  } finally {
    laedt.value = false
  }
}
</script>

<template>
  <section class="mx-auto my-10 w-full max-w-2xl px-4">
    <!-- DaisyUI-Komponenten: card, alert, btn, link, loading -->
    <div class="card border border-base-300 bg-base-200 shadow-xl">
      <div class="card-body text-base gap-6 sm:p-10">
        <header>
          <h1 class="text-3xl font-bold text-primary">Registrieren</h1>
          <p class="mt-1 opacity-80">Leg dein Konto an, um Aufgaben zu bearbeiten.</p>
        </header>

        <template v-if="erfolg">
          <div role="status" class="alert alert-success text-base font-medium">
            <Icon icon="tabler:circle-check" width="24" />
            <span>{{ erfolg }}</span>
          </div>
          <router-link to="/login" class="btn btn-primary text-base">Zum Login</router-link>
        </template>

        <form v-else novalidate class="flex flex-col gap-6" @submit.prevent="absenden">
          <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
            <Icon icon="tabler:alert-circle" width="24" />
            <span>{{ fehler }}</span>
          </div>

          <!-- Zwei Spalten ab Tablet-Breite, auf dem Handy untereinander -->
          <div class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
            <FormFeld v-model="form.vorname" label="Vorname" icon="tabler:user" autocomplete="given-name" :fehler="felder.vorname" />
            <FormFeld v-model="form.nachname" label="Nachname" icon="tabler:user" autocomplete="family-name" :fehler="felder.nachname" />
            <FormFeld v-model="form.username" class="sm:col-span-2" label="Username" icon="tabler:at" autocomplete="username" :fehler="felder.username" />
            <FormFeld v-model="form.email" label="E-Mail" icon="tabler:mail" type="email" autocomplete="email" :fehler="felder.email" />
            <FormFeld v-model="form.emailWiederholen" label="E-Mail wiederholen" icon="tabler:mail" type="email" :fehler="felder.emailWiederholen" />
            <FormFeld v-model="form.passwort" label="Passwort" icon="tabler:lock" type="password" autocomplete="new-password" :fehler="felder.passwort" />
            <FormFeld v-model="form.passwortWiederholen" label="Passwort wiederholen" icon="tabler:lock" type="password" autocomplete="new-password" :fehler="felder.passwortWiederholen" />
          </div>

          <button type="submit" class="btn btn-primary text-base btn-block" :disabled="laedt">
            <span v-if="laedt" class="loading loading-spinner"></span>
            Konto anlegen
          </button>
          <p class="text-center">
            Schon registriert?
            <router-link to="/login" class="link font-semibold">Zum Login</router-link>
          </p>
        </form>
      </div>
    </div>
  </section>
</template>
