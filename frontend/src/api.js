import axios from 'axios'

// Zentrale Stelle für alle Anfragen ans Backend.
// Beispiel: const { data } = await api.get('/health')
const api = axios.create({
  baseURL: '/api',
})

export default api
