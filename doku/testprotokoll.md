# Testprotokoll

Grundlage ist der Testplan des Originalprojekts von 2025 (Fälle 1 bis 5), angepasst an den
Neuaufbau. Die Fälle 6 bis 8 sind neu dazugekommen.

Durchgeführt am 28.12.2026 mit Testkonten und Beispielaufgaben.

| Nr. | Testziel | Aktion | Erwartetes Ergebnis | Bestanden |
|---|---|---|---|---|
| 1 | Registrierung | Neues Konto mit gültigen Daten anlegen | Konto wird angelegt, Erfolgsmeldung erscheint | Ja |
| 2 | Registrierung | Bereits vergebenen Username verwenden | Kein neues Konto, „Dieser Username ist bereits vergeben.“ | Ja |
| 3 | Login | Richtige E-Mail, falsches Passwort | „E-Mail oder Passwort ist falsch.“ | Ja |
| 4 | Benutzerverwaltung | Admin sperrt ein Konto, danach Login damit | Login wird mit Hinweis auf die Sperre abgelehnt | Ja |
| 5 | Aufgabenübersicht | Als Teilnehmer anmelden | Alle Aufgaben werden angezeigt | Ja |
| 6 | Antwort abgeben | PDF hochladen, dann eine andere PDF hochladen | Die neue Datei ersetzt die alte | Ja |
| 7 | Upload prüfen | Textdatei mit der Endung .pdf hochladen | „Das ist keine gültige PDF-Datei.“ | Ja |
| 8 | Rechte auf dem Server | Als Teilnehmer `/api/antworten/pdf?id=1` aufrufen | Status 403, „Dafür brauchst du Adminrechte.“ | Ja |

## Unterschiede zu 2025

- **Fall 3:** Damals lautete die Meldung „Passwort ungültig“. Damit konnte man herausfinden,
  welche E-Mail-Adressen ein Konto haben. Jetzt ist die Meldung in beiden Fällen gleich.
- **Fall 8:** Damals wurden die Rechte nur im Frontend geprüft. Jetzt prüft der Server jede Anfrage.
