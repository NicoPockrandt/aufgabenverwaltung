import { ref } from 'vue'
import api from './api'

// Der angemeldete Benutzer, überall in der App nutzbar. null = niemand angemeldet.
export const benutzer = ref(null)

let geladen = false

// Fragt den Server einmal nach dem Laden der Seite, ob noch jemand angemeldet ist.
export async function benutzerLaden() {
  if (geladen) return
  try {
    const { data } = await api.get('/me')
    benutzer.value = data.benutzer
    geladen = true
  } catch {
    benutzer.value = null
  }
}

export async function anmelden(email, passwort) {
  const { data } = await api.post('/login', { email, passwort })
  benutzer.value = data.benutzer
}

export async function abmelden() {
  await api.post('/logout')
  benutzer.value = null
}
