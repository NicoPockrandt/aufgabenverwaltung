import { createRouter, createWebHistory } from 'vue-router'
import { benutzer, benutzerLaden } from './auth'
import HomeView from './views/HomeView.vue'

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
  // Unbekannte Adressen führen zurück zur Startseite.
  { path: '/:pathMatch(.*)*', redirect: '/' },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Läuft vor jedem Seitenwechsel. Das ist nur Bequemlichkeit für den Benutzer:
// Die echte Rechteprüfung macht immer der Server.
router.beforeEach(async (ziel) => {
  await benutzerLaden()
  if (ziel.meta.nurAngemeldet && !benutzer.value) return { name: 'login' }
  if (ziel.meta.nurAdmin && benutzer.value.rolle !== 'Admin') return { name: 'dashboard' }
  if (['login', 'register'].includes(ziel.name) && benutzer.value) return { name: 'dashboard' }
})

export default router
