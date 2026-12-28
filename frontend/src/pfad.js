// Prüft eine Adresse aus ?weiter=..., bevor wir dorthin wechseln. Erlaubt sind nur Seiten
// dieser App, also Pfade mit genau einem / am Anfang. Sonst könnte jemand einen Link
// verschicken, der nach dem Login auf eine fremde Seite führt.
export function sichererPfad(pfad) {
  return typeof pfad === 'string' && /^\/(?![/\\])/.test(pfad) ? pfad : '/dashboard'
}
