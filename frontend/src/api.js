import axios from 'axios'

// Zentrale Stelle für alle Anfragen ans Backend.
// Beispiel: const { data } = await api.get('/health')
//
// Antwortet der Server mit einem Fehler (4xx oder 5xx), löst Axios einen Fehler aus, den die
// Views mit try/catch abfangen. Die Meldung steht dann in e.response.data.fehler.
// Gibt es kein e.response, war der Server gar nicht erreichbar.
// BASE_URL ist lokal "/", in der Demo der Unterpfad
export const apiBasis = `${import.meta.env.BASE_URL}api`

const api = axios.create({
  baseURL: apiBasis,
})

export default api
