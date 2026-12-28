<script setup>
// Zeigt mehrere Bilder nacheinander und wechselt alle fünf Sekunden von selbst.
// Das Karussell ist von DaisyUI. Von uns kommen nur der Timer und die Punkte darunter.
import { onMounted, onUnmounted, ref } from 'vue'

// Jedes Bild braucht src (Datei) und alt (Beschreibung für Screenreader).
const props = defineProps({ bilder: { type: Array, required: true } })

const karussell = ref(null) // das HTML-Element, damit wir es scrollen können
const aktiv = ref(0)
let timer = null

// Scrollt nur im Karussell. scrollIntoView() würde die ganze Seite mitbewegen.
function zeigen(nummer) {
  karussell.value.scrollTo({ left: nummer * karussell.value.clientWidth, behavior: 'smooth' })
}

function anhalten() {
  clearInterval(timer)
}

// Wer im Betriebssystem Animationen abgeschaltet hat, wechselt die Bilder nur selbst.
function starten() {
  anhalten()
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
  // Das % springt nach dem letzten Bild wieder auf 0, also zum ersten.
  timer = setInterval(() => zeigen((aktiv.value + 1) % props.bilder.length), 5000)
}

// Hält die Punkte passend, auch wenn jemand auf dem Handy wischt.
function gescrollt() {
  aktiv.value = Math.round(karussell.value.scrollLeft / karussell.value.clientWidth)
}

onMounted(starten)
onUnmounted(anhalten)
</script>

<template>
  <!-- DaisyUI-Komponenten: carousel, btn. Unter der Maus oder beim Durchtabben hält es an. -->
  <div @mouseenter="anhalten" @mouseleave="starten" @focusin="anhalten" @focusout="starten">
    <div ref="karussell" class="carousel w-full rounded-lg shadow-2xl" @scroll="gescrollt">
      <div v-for="bild in bilder" :key="bild.src" class="carousel-item w-full">
        <img :src="bild.src" :alt="bild.alt" class="aspect-video w-full object-cover" />
      </div>
    </div>
    <div class="mt-4 flex justify-center gap-3">
      <button
        v-for="(bild, nummer) in bilder"
        :key="bild.src"
        type="button"
        class="btn btn-circle btn-xs"
        :class="nummer === aktiv ? 'btn-primary' : 'btn-outline'"
        :aria-label="`Bild ${nummer + 1} zeigen`"
        :aria-current="nummer === aktiv"
        @click="zeigen(nummer)"
      ></button>
    </div>
  </div>
</template>
