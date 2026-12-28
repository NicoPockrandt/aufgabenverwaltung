<script setup>
// Adminbereich: Rolle ändern, Konten sperren und entsperren.
import { onMounted, ref } from 'vue'
import { Icon } from '@iconify/vue'
import api from '../api'
import { benutzer as ich } from '../auth' // der angemeldete Admin
import AdminNavi from '../components/AdminNavi.vue'

const konten = ref(null) // null = noch nicht geladen
const fehler = ref('')
const erfolg = ref('')
const speichert = ref(false) // sperrt die Eingaben, solange gespeichert wird
const stand = ref(0) // ändert sich nach jedem Speichern und baut die Tabelle neu auf

async function laden() {
  const { data } = await api.get('/benutzer')
  konten.value = data.benutzer
}

function meldung(e) {
  return e.response?.data?.fehler ?? 'Der Server ist nicht erreichbar.'
}

onMounted(async () => {
  try {
    await laden()
  } catch (e) {
    fehler.value = meldung(e)
  }
})

// Speichert sofort, wenn Rolle oder Status geändert werden.
async function aendern(konto, rolle, aktiv) {
  fehler.value = ''
  erfolg.value = ''
  speichert.value = true
  try {
    await api.patch('/benutzer', { user_id: String(konto.user_id), rolle, aktiv })
    erfolg.value = `${konto.first_name} ${konto.last_name}: ${rolle}, ${aktiv ? 'aktiv' : 'gesperrt'}`
  } catch (e) {
    fehler.value = meldung(e)
  }
  // Immer neu laden, damit die Seite zeigt, was wirklich in der Datenbank steht.
  try {
    await laden()
    stand.value++
  } catch (e) {
    fehler.value ||= meldung(e)
  } finally {
    speichert.value = false
  }
}
</script>

<template>
  <section class="mx-auto my-10 flex w-full max-w-5xl flex-col gap-8 px-4">
    <h1 class="text-3xl font-bold text-primary">Benutzerverwaltung</h1>
    <AdminNavi />

    <!-- DaisyUI-Komponenten: alert, card, table, select, toggle, badge -->
    <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
      <Icon icon="tabler:alert-circle" width="24" />
      <span>{{ fehler }}</span>
    </div>
    <div v-if="erfolg" role="status" class="alert alert-success text-base font-medium">
      <Icon icon="tabler:circle-check" width="24" />
      <span>Gespeichert. {{ erfolg }}</span>
    </div>

    <div v-if="konten" class="card border border-base-300 bg-base-200 shadow-xl">
      <div class="card-body text-base">
        <div class="overflow-x-auto">
          <table class="table text-base">
            <thead>
              <tr>
                <th>Name</th>
                <th>E-Mail</th>
                <th>Rolle</th>
                <th>Aktiv</th>
              </tr>
            </thead>
            <tbody :key="stand">
              <tr v-for="konto in konten" :key="konto.user_id">
                <td>
                  <p class="font-semibold">
                    {{ konto.first_name }} {{ konto.last_name }}
                    <span v-if="konto.user_id === ich?.user_id" class="badge badge-secondary text-base font-bold">Du</span>
                  </p>
                  <p class="opacity-80">{{ konto.username }}</p>
                </td>
                <td>{{ konto.email }}</td>
                <td>
                  <!-- Beim eigenen Konto sind die Felder deaktiviert. Die echte Prüfung macht der Server. -->
                  <select
                    class="select w-32 text-base"
                    :value="konto.rolle"
                    :disabled="speichert || konto.user_id === ich?.user_id"
                    :aria-label="`Rolle von ${konto.username}`"
                    @change="aendern(konto, $event.target.value, konto.state === 1)"
                  >
                    <option>User</option>
                    <option>Admin</option>
                  </select>
                </td>
                <td>
                  <input
                    type="checkbox"
                    class="toggle toggle-primary"
                    :checked="konto.state === 1"
                    :disabled="speichert || konto.user_id === ich?.user_id"
                    :aria-label="`Konto von ${konto.username} aktiv`"
                    @change="aendern(konto, konto.rolle, $event.target.checked)"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</template>
