<script setup>
import { Icon } from '@iconify/vue'

// Zeigt Aufgaben als Liste an. Wird im Dashboard und in der Aufgabenverwaltung benutzt.
defineProps({
  aufgaben: { type: Array, required: true },
  fehler: { type: String, default: '' },
  bearbeiten: { type: Boolean, default: false }, // Teilnehmer bearbeiten, Admins sehen nur die PDF
})

function datum(wert) {
  return new Date(wert.replace(' ', 'T')).toLocaleDateString('de-DE')
}
</script>

<template>
  <!-- DaisyUI-Komponenten: alert, list, btn -->
  <div v-if="fehler" role="alert" class="alert alert-error">
    <Icon icon="tabler:alert-circle" width="24" />
    <span>{{ fehler }}</span>
  </div>
  <p v-else-if="aufgaben.length === 0" class="opacity-80">Noch keine Aufgaben vorhanden.</p>
  <ul v-else class="list">
    <li v-for="aufgabe in aufgaben" :key="aufgabe.task_id" class="list-row items-center px-0">
      <Icon icon="tabler:file-text" width="28" class="text-primary" />
      <div class="min-w-0">
        <p class="font-semibold wrap-anywhere">{{ aufgabe.name }}</p>
        <p class="text-sm opacity-80 wrap-anywhere">
          {{ aufgabe.file_name }} · {{ datum(aufgabe.uploaded_at) }}
        </p>
      </div>
      <router-link
        v-if="bearbeiten"
        :to="{ name: 'aufgabe', params: { id: aufgabe.task_id } }"
        class="btn btn-primary btn-sm"
        :aria-label="`Bearbeiten: ${aufgabe.name}`"
      >
        Bearbeiten
      </router-link>
      <a
        v-else
        :href="`/api/aufgaben/pdf?id=${aufgabe.task_id}`"
        target="_blank"
        class="btn btn-primary btn-sm"
        :aria-label="`PDF öffnen: ${aufgabe.name}`"
      >
        <Icon icon="tabler:external-link" width="18" />
        PDF öffnen
      </a>
    </li>
  </ul>
</template>
