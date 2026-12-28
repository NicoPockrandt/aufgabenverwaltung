import { createRouter, createWebHistory } from 'vue-router'
import api from './api'
import { benutzer, benutzerLaden } from './auth'
import HomeView from './views/HomeView.vue'
import FehlerView from './views/FehlerView.vue'

// Eine Route verbindet eine Adresse mit der View, die dort angezeigt wird.
// import() lädt eine View erst, wenn man sie öffnet. Das macht den ersten Aufruf schneller.
// Unter meta steht, wer die Seite sehen darf. Ausgewertet wird das unten in beforeEach.
const routes = [
  { path: '/', name: 'home', component: HomeView },
  { path: '/login', name: 'login', component: () => import('./views/LoginView.vue') },
  { path: '/register', name: 'register', component: () => import('./views/RegisterView.vue') },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('./views/DashboardView.vue'),
    meta: { nurAngemeldet: true },
  },
  {
    path: '/aufgaben/:id', // :id steht für die Nummer der Aufgabe, z. B. /aufgaben/3
    name: 'aufgabe',
    component: () => import('./views/AufgabeView.vue'),
    meta: { nurAngemeldet: true },
  },
  {
    path: '/admin',
    name: 'admin',
    component: () => import('./views/AdminStatistikView.vue'),
    meta: { nurAngemeldet: true, nurAdmin: true },
  },
  {
    path: '/admin/aufgaben',
    name: 'admin-aufgaben',
    component: () => import('./views/AdminAufgabenView.vue'),
    meta: { nurAngemeldet: true, nurAdmin: true },
  },
  {
    path: '/admin/antworten',
    name: 'admin-antworten',
    component: () => import('./views/AdminAntwortenView.vue'),
    meta: { nurAngemeldet: true, nurAdmin: true },
  },
  {
    path: '/admin/benutzer',
    name: 'admin-benutzer',
    component: () => import('./views/AdminBenutzerView.vue'),
    meta: { nurAngemeldet: true, nurAdmin: true },
  },
  // Nur diese vier Nummern sind erlaubt. props: true gibt die Nummer an die FehlerView weiter.
  { path: '/fehler/:code(401|403|404|500)', name: 'fehler', component: FehlerView, props: true },
  // Fängt alles ab, was oben nicht gepasst hat, und zeigt die 404-Seite.
  { path: '/:pathMatch(.*)*', component: FehlerView, props: { code: '404' } },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

// Läuft vor jedem Seitenwechsel. Das ist nur Bequemlichkeit für den Benutzer:
// Die echte Rechteprüfung macht immer der Server.
router.beforeEach(async (ziel) => {
  // In der Demo gibt es nur die festen Testkonten
  if (import.meta.env.VITE_DEMO && ziel.name === 'register') return { name: 'login' }

  try {
    await benutzerLaden()
  } catch {
    // Der Server antwortet nicht. Startseite und Fehlerseite funktionieren auch ohne ihn.
    if (ziel.name === 'home' || ziel.name === 'fehler') return
    return { name: 'fehler', params: { code: '500' }, query: { weiter: ziel.fullPath } }
  }
  // weiter merkt sich die gewünschte Seite, damit man nach dem Login dort landet.
  if (ziel.meta.nurAngemeldet && !benutzer.value) {
    return { name: 'fehler', params: { code: '401' }, query: { weiter: ziel.fullPath } }
  }

  // Teilnehmer sehen auf Adminseiten die 403-Seite.
  if (ziel.meta.nurAdmin && benutzer.value.rolle !== 'Admin') return { name: 'fehler', params: { code: '403' } }
  if (['login', 'register'].includes(ziel.name) && benutzer.value) return { name: 'dashboard' }
})

// Läuft bei jeder Antwort vom Server. 401 heißt hier: Die Sitzung ist abgelaufen, während
// jemand auf einer geschützten Seite war. Die Fehlerseite leitet dann zum Login weiter.
api.interceptors.response.use(undefined, (fehler) => {
  const seite = router.currentRoute.value
  if (fehler.response?.status === 401 && seite.meta.nurAngemeldet) {
    benutzer.value = null
    router.push({ name: 'fehler', params: { code: '401' }, query: { weiter: seite.fullPath } })
  }
  return Promise.reject(fehler) // die View soll den Fehler trotzdem noch mitbekommen
})

export default router
