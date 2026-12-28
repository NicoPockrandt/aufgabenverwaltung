<script setup>
// Login mit E-Mail und Passwort. Danach geht es zu der Seite, die man öffnen wollte.
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { anmelden } from '../auth'
import FormFeld from '../components/FormFeld.vue'
import { sichererPfad } from '../pfad'

const route = useRoute()
const router = useRouter()
const email = ref('')
const passwort = ref('')
const fehler = ref('')
const laedt = ref(false) // sperrt den Knopf, solange die Anfrage läuft

const demo = !!import.meta.env.VITE_DEMO
const demoKonten = [
  { name: 'Ausbilder', email: 'ausbilder@demo.de', passwort: 'demo-ausbilder',
    kann: ['Übersicht mit den wichtigsten Zahlen', 'Aufgaben und Benutzer verwalten (nur ansehen)', 'Unter „Antworten“ eine abgegebene Lösung als PDF öffnen'] },
  { name: 'Teilnehmer', email: 'teilnehmer@demo.de', passwort: 'demo-teilnehmer',
    kann: ['Sechs Java-Aufgaben in der Übersicht', 'Eine Aufgabe öffnen und das PDF lesen', 'Bei Aufgabe 1 die schon abgegebene Antwort sehen'] },
]

function demoAnmelden(konto) {
  email.value = konto.email
  passwort.value = konto.passwort
  absenden()
}

async function absenden() {
  fehler.value = ''
  laedt.value = true
  try {
    await anmelden(email.value, passwort.value)
    router.push(sichererPfad(route.query.weiter)) // ohne weiter geht es zum Dashboard
  } catch (e) {
    fehler.value = e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
  } finally {
    laedt.value = false
  }
}
</script>

<template>
  <section class="mx-auto my-10 w-full max-w-md px-4">
    <!-- DaisyUI-Komponenten: card, alert, btn, link, loading -->
    <div class="card border border-base-300 bg-base-200 shadow-xl">
      <div class="card-body text-base gap-6 sm:p-10">
        <header>
          <h1 class="text-3xl font-bold text-primary">Login</h1>
          <p class="mt-1 opacity-80">Schön, dass du wieder da bist.</p>
        </header>

        <form novalidate class="flex flex-col gap-6" @submit.prevent="absenden">
          <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
            <Icon icon="tabler:alert-circle" width="24" />
            <span>{{ fehler }}</span>
          </div>

          <div class="flex flex-col gap-3">
            <FormFeld v-model="email" label="E-Mail" icon="tabler:mail" type="email" autocomplete="email" />
            <FormFeld v-model="passwort" label="Passwort" icon="tabler:lock" type="password" autocomplete="current-password" />
          </div>

          <button type="submit" class="btn btn-primary text-base btn-block" :disabled="laedt">
            <span v-if="laedt" class="loading loading-spinner"></span>
            Einloggen
          </button>
          <div v-if="demo" class="flex flex-col gap-4">
            <p class="opacity-80">
              Das ist eine Demo mit Beispieldaten. Such dir eine Rolle aus, ein Passwort brauchst du nicht.
              Hochladen, Ändern, Löschen und Registrieren sind abgeschaltet.
            </p>
            <div v-for="konto in demoKonten" :key="konto.email" class="rounded-box border border-base-300 p-4">
              <ul class="mb-3 list-disc pl-5 text-sm opacity-80">
                <li v-for="punkt in konto.kann" :key="punkt">{{ punkt }}</li>
              </ul>
              <button type="button" class="btn btn-outline btn-block text-base" :disabled="laedt" @click="demoAnmelden(konto)">
                Als {{ konto.name }} anmelden
              </button>
            </div>
          </div>

          <p v-else class="text-center">
            Noch kein Konto?
            <router-link to="/register" class="link font-semibold">Registrieren</router-link>
          </p>
        </form>
      </div>
    </div>
  </section>
</template>
