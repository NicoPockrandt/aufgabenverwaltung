<script setup>
// Schaltet zwischen hellem und dunklem Design um und merkt sich die Wahl im Browser.
import { ref, watchEffect } from 'vue'
import { Icon } from '@iconify/vue'

const SCHLUESSEL = 'theme'

// Zuerst die gespeicherte Wahl, sonst die Einstellung des Betriebssystems.
const gespeichert = localStorage.getItem(SCHLUESSEL)
const systemDunkel = window.matchMedia('(prefers-color-scheme: dark)').matches
const dunkel = ref(gespeichert ? gespeichert === 'cmykdark' : systemDunkel)

// watchEffect läuft sofort und danach jedes Mal, wenn sich "dunkel" ändert.
watchEffect(() => {
  document.documentElement.dataset.theme = dunkel.value ? 'cmykdark' : 'cmyklight'
})

function umschalten() {
  dunkel.value = !dunkel.value
  localStorage.setItem(SCHLUESSEL, dunkel.value ? 'cmykdark' : 'cmyklight')
}
</script>

<template>
  <button
    type="button"
    class="btn btn-ghost btn-circle tooltip tooltip-left before:text-base before:font-semibold"
    :aria-label="dunkel ? 'Helles Design einschalten' : 'Dunkles Design einschalten'"
    :data-tip="dunkel ? 'Helles Design' : 'Dunkles Design'"
    @click="umschalten"
  >
    <Icon :icon="dunkel ? 'fluent-emoji:sun' : 'fluent-emoji:full-moon'" width="32" />
  </button>
</template>
