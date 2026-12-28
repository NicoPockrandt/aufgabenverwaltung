import { createApp } from 'vue'
import { addCollection } from '@iconify/vue'
import App from './App.vue'
import router from './router'
import icons from './assets/icons.json'
import './style.css'

// Icons liegen im Projekt, damit sie nicht aus dem Internet nachgeladen werden.
icons.forEach((sammlung) => addCollection(sammlung))

createApp(App).use(router).mount('#app')
