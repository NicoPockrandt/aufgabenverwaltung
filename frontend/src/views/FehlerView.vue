<script setup>
// Eine Seite für alle Fehler, bei denen die ganze Seite nicht angezeigt werden kann.
// Sie erklärt kurz, was los ist, und leitet nach fünf Sekunden von selbst weiter.
// Fehler in Formularen stehen weiter direkt am Feld.
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { benutzer } from '../auth'
import { sichererPfad } from '../pfad'

const props = defineProps({ code: { type: String, required: true } })
const route = useRoute()
const router = useRouter()

// Die Farben stehen ganz ausgeschrieben da, weil Tailwind sie sonst nicht findet.
const texte = {
  401: {
    spruch: 'Ich bin doch angemeldet...',
    erklaerung: 'Leider nicht, oder deine Sitzung ist abgelaufen. Bitte melde dich an, dann geht es weiter.',
    icon: 'tabler:lock',
    farbe: 'text-warning',
  },
  403: {
    spruch: 'Nur mal kurz gucken...',
    erklaerung: 'Dafür brauchst du Adminrechte. Wenn du hier wirklich reinmusst, sprich deinen Ausbilder an.',
    icon: 'tabler:shield-lock',
    farbe: 'text-warning',
  },
  404: {
    spruch: 'Einfach mal klicken...',
    erklaerung: 'Hier gibt es nichts zu sehen. Vielleicht ist die Adresse vertippt oder der Inhalt wurde gelöscht.',
    icon: 'tabler:map-question',
    farbe: 'text-accent',
  },
  500: {
    spruch: 'Der Server läuft immer...',
    erklaerung: 'Gerade antwortet er leider nicht. Das liegt nicht an dir. Wir versuchen es gleich noch einmal.',
    icon: 'tabler:server-off',
    farbe: 'text-error',
  },
}
const text = computed(() => texte[props.code])

// Wohin es weitergeht und was auf dem Knopf steht. weiter ist die Seite, die man öffnen wollte.
const ziel = computed(() => {
  const { weiter } = route.query
  if (props.code === '401') return { adresse: { name: 'login', query: { weiter } }, knopf: 'Zum Login' }
  if (props.code === '500') return { adresse: sichererPfad(weiter), knopf: 'Erneut versuchen' }
  if (benutzer.value) return { adresse: '/dashboard', knopf: 'Zu meinen Aufgaben' }
  return { adresse: '/', knopf: 'Zur Startseite' }
})

const sekunden = ref(5)
let timer = null

function countdownStarten() {
  clearInterval(timer)
  sekunden.value = 5
  timer = setInterval(() => {
    sekunden.value--
    if (sekunden.value === 0) weiterleiten()
  }, 1000)
}

// Läuft nach fünf Sekunden von selbst oder sofort über den Knopf.
// replace statt push: Sonst landet man mit dem Zurück-Knopf wieder auf der Fehlerseite.
async function weiterleiten() {
  clearInterval(timer)
  await router.replace(ziel.value.adresse)
  // Ist der Server noch aus, bleiben wir auf der Fehlerseite und zählen von vorn.
  if (offen) countdownStarten()
}

let offen = true
onMounted(countdownStarten)
// Ohne Aufräumen würde der Timer auf der nächsten Seite weiterlaufen.
onUnmounted(() => {
  offen = false
  clearInterval(timer)
})
</script>

<template>
  <!-- DaisyUI-Komponenten: hero, loading, countdown, btn -->
  <section class="hero py-16">
    <div class="hero-content max-w-3xl flex-col gap-8 text-center">
      <Icon :icon="text.icon" width="140" :class="text.farbe" />
      <div role="alert">
        <p class="mb-3 text-lg font-semibold opacity-80">Fehler {{ code }}</p>
        <h1 class="text-3xl font-bold text-primary sm:text-4xl md:text-5xl">{{ text.spruch }}</h1>
        <p class="text-2xl font-bold text-secondary sm:text-3xl md:text-4xl">haben Sie gesagt.</p>
        <p class="mt-8 max-w-xl text-lg">{{ text.erklaerung }}</p>
      </div>
      <p class="flex items-center gap-3 text-lg">
        <span class="loading loading-spinner" :class="text.farbe"></span>
        <span v-if="sekunden > 0">
          Weiter geht es in
          <span class="countdown font-bold"><span :style="{ '--value': sekunden }">{{ sekunden }}</span></span>
          {{ sekunden === 1 ? 'Sekunde' : 'Sekunden' }}
        </span>
        <span v-else>Einen Moment...</span>
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <button type="button" class="btn btn-primary text-base" @click="weiterleiten">{{ ziel.knopf }}</button>
        <router-link v-if="ziel.adresse !== '/'" to="/" class="btn btn-outline btn-secondary text-base">
          Zur Startseite
        </router-link>
      </div>
    </div>
  </section>
</template>
