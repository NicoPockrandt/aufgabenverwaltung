<script setup>
// Ein Eingabefeld mit Beschriftung, Icon und Fehlertext, z. B. für Registrieren und Login.
// DaisyUI-Komponenten: fieldset, input
import { useId } from 'vue'
import { Icon } from '@iconify/vue'

defineProps({
  label: { type: String, required: true },
  icon: { type: String, required: true },
  type: { type: String, default: 'text' },
  autocomplete: { type: String, default: 'off' },
  fehler: { type: String, default: '' },
})

// Verbindet das Feld mit v-model in der View, die es benutzt.
const wert = defineModel({ type: String, required: true })
const id = useId()
</script>

<template>
  <div class="fieldset content-start py-0">
    <label :for="id" class="fieldset-legend text-sm">{{ label }}</label>
    <div class="input w-full" :class="{ 'input-error': fehler }">
      <Icon :icon="icon" class="shrink-0 opacity-60" width="18" />
      <input
        :id="id"
        v-model="wert"
        :type="type"
        :autocomplete="autocomplete"
        :aria-invalid="fehler !== ''"
        :aria-describedby="fehler ? `${id}-fehler` : undefined"
      />
    </div>
    <p v-if="fehler" :id="`${id}-fehler`" class="fehlertext text-sm">{{ fehler }}</p>
  </div>
</template>

<style scoped>
/* Fehlerfarbe leicht zur Textfarbe gemischt, damit sie hell und dunkel gut lesbar ist */
.fehlertext {
  color: color-mix(in oklab, var(--color-error) 75%, var(--color-base-content));
}
</style>
