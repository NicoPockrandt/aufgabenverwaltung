import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  base: process.env.VITE_BASE || '/',
  plugins: [tailwindcss(), vue()],
  server: {
    // Alles unter /api leitet Vite an das PHP-Backend weiter.
    // Für den Browser kommt damit alles von einer Adresse, CORS entfällt.
    proxy: {
      '/api': 'http://localhost:8000',
    },
  },
})
