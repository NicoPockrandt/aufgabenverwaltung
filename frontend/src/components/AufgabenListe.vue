<script setup>
import { apiBasis } from '../api'
import { Icon } from '@iconify/vue'

// Zeigt Aufgaben als Liste an. Wird im Dashboard und in der Aufgabenverwaltung benutzt.
defineProps({
  aufgaben: { type: Array, required: true },
  fehler: { type: String, default: '' },
  bearbeiten: { type: Boolean, default: false }, // für Teilnehmer: Knopf zur Aufgabenseite
  verwalten: { type: Boolean, default: false }, // für Admins: umbenennen und löschen
})
// Die Liste meldet nur, was geklickt wurde. Was dann passiert, entscheidet die View.
defineEmits(['umbenennen', 'loeschen'])

// Aus "2026-12-28 12:00:00" wird "28.12.2026". Das T macht daraus ein gültiges ISO-Datum.
function datum(wert) {
  return new Date(wert.replace(' ', 'T')).toLocaleDateString('de-DE')
}
</script>

<template>
  <!-- DaisyUI-Komponenten: alert, list, btn, tooltip -->
  <div v-if="fehler" role="alert" class="alert alert-error text-base font-medium">
    <Icon icon="tabler:alert-circle" width="24" />
    <span>{{ fehler }}</span>
  </div>
  <p v-else-if="aufgaben.length === 0" class="opacity-80">Noch keine Aufgaben vorhanden.</p>
  <ul v-else class="list">
    <li v-for="aufgabe in aufgaben" :key="aufgabe.task_id" class="list-row items-center px-0">
      <Icon icon="tabler:file-text" width="28" class="text-primary" />
      <div class="min-w-0">
        <p class="text-lg font-semibold wrap-anywhere">{{ aufgabe.name }}</p>
        <p class="text-base opacity-80 wrap-anywhere">
          {{ aufgabe.file_name }} · {{ datum(aufgabe.uploaded_at) }}
        </p>
      </div>
      <router-link
        v-if="bearbeiten"
        :to="{ name: 'aufgabe', params: { id: aufgabe.task_id } }"
        class="btn btn-primary btn-sm text-sm"
        :aria-label="`Bearbeiten: ${aufgabe.name}`"
      >
        Bearbeiten
      </router-link>
      <div v-else class="flex flex-col items-end gap-2 sm:flex-row sm:items-center">
        <a
          :href="`${apiBasis}/aufgaben/pdf?id=${aufgabe.task_id}`"
          target="_blank"
          class="btn btn-primary btn-sm text-sm"
          :aria-label="`PDF öffnen: ${aufgabe.name}`"
        >
          <Icon icon="tabler:external-link" width="18" />
          PDF öffnen
        </a>
        <div v-if="verwalten" class="flex gap-2">
          <button
            type="button"
            class="btn btn-square btn-ghost btn-sm hover:border-warning hover:bg-warning hover:text-warning-content tooltip tooltip-warning before:text-base before:font-semibold"
            data-tip="Umbenennen"
            :aria-label="`Umbenennen: ${aufgabe.name}`"
            @click="$emit('umbenennen', aufgabe)"
          >
            <Icon icon="tabler:pencil" width="18" />
          </button>
          <button
            type="button"
            class="btn btn-square btn-ghost btn-sm hover:border-error hover:bg-error hover:text-error-content tooltip tooltip-error before:text-base before:font-semibold"
            data-tip="Löschen"
            :aria-label="`Löschen: ${aufgabe.name}`"
            @click="$emit('loeschen', aufgabe)"
          >
            <Icon icon="tabler:trash" width="18" />
          </button>
        </div>
      </div>
    </li>
  </ul>
</template>
