<script setup>
// Nach der wiedergefundenen Startseite von 2025 neu aufgebaut.
import { Icon } from '@iconify/vue'
import { benutzer } from '../auth'
import BildKarussell from '../components/BildKarussell.vue'
import graffiti from '../assets/werde_fachinformatiker.jpg'
import schreibtisch from '../assets/schreibtisch.svg'
import serverraum from '../assets/serverraum.svg'

// In der öffentlichen Demo: Hinweis statt Registrieren
const demo = !!import.meta.env.VITE_DEMO

const bilder = [
  { src: graffiti, alt: 'Graffiti mit dem Schriftzug Werde Fachinformatiker' },
  { src: schreibtisch, alt: 'Schreibtisch bei Nacht mit Monitor, Kaffeetassen und Quietscheente' },
  { src: serverraum, alt: 'Serverraum, in dem jemand einen Stecker gezogen hat' },
]
</script>

<template>
  <div class="m-5 bg-base-200">
    <section class="hero py-10">
      <div class="hero-content flex-col gap-10 xl:flex-row-reverse">
        <BildKarussell :bilder="bilder" class="w-full max-w-sm" />
        <div>
          <h1 class="text-3xl font-bold text-primary sm:text-4xl md:text-6xl">Werde Fachinformatiker...</h1>
          <p class="mb-2 text-2xl font-bold text-secondary sm:text-3xl md:text-5xl">haben Sie gesagt.</p>
          <div class="mt-10 flex flex-wrap gap-5">
            <router-link v-if="benutzer" to="/dashboard" class="btn btn-primary btn-lg text-xl font-bold">
              Zu meinen Aufgaben
            </router-link>
            <template v-else>
              <router-link to="/login" class="btn btn-primary btn-lg text-xl font-bold">
                {{ demo ? 'Demo ausprobieren' : 'Login' }}
              </router-link>
              <router-link v-if="!demo" to="/register" class="btn btn-secondary btn-lg text-xl font-bold">
                Registrieren
              </router-link>
              <p v-if="demo" class="basis-full max-w-md opacity-80">
                Das ist eine Demo mit Beispieldaten. Du kannst dich als Ausbilder oder Teilnehmer umsehen,
                Speichern ist abgeschaltet.
              </p>
            </template>
          </div>
        </div>
      </div>
    </section>

    <section class="flex justify-center px-5 pb-16 pt-8">
      <div class="card w-full max-w-md bg-base-300 shadow-lg">
        <figure class="gap-4 pt-6">
          <Icon icon="fluent-emoji:printer" width="90" />
          <svg
            class="h-20 w-20 stroke-accent"
            viewBox="0 0 24 24"
            fill="none"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
          </svg>
          <Icon icon="fluent-emoji:mobile-phone" width="90" />
        </figure>
        <div class="card-body text-base">
          <h2 class="card-title text-3xl text-primary">Papier oder digital?</h2>
          <p class="text-lg">Bearbeite deine Aufgaben digital statt auf Papier.</p>
          <p class="text-lg">
            Aufgabe zum Selberzeichnen dabei? Such dir der Umwelt zuliebe ein Programm, mit dem du
            sie am Computer erledigen kannst.
          </p>
        </div>
      </div>
    </section>
  </div>
</template>
