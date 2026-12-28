# Testprotokoll

Grundlage ist der Testplan des Originalprojekts von 2025 (Fälle 1 bis 5), angepasst an den
Neuaufbau. Die Fälle 6 bis 11 sind neu dazugekommen.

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
| 8 | Rechte auf dem Server | Als Teilnehmer `/api/antworten/pdf?id=1` aufrufen | Fehlerseite 403, „Dafür brauchst du Adminrechte.“, danach weiter zum Dashboard | Ja |
| 9 | Fehlerseite 404 | `/quatsch` und `/api/aufgaben/pdf?id=999` aufrufen | Fehlerseite 404, danach weiter zum Dashboard | Ja |
| 10 | Fehlerseite 401 | Ohne Login `/dashboard` aufrufen | Fehlerseite 401, danach Login und zurück zur gewünschten Seite | Ja |
| 11 | Fehlerseite 500 | PHP-Server stoppen und das Dashboard neu laden | Fehlerseite 500, neuer Versuch alle 5 Sekunden | Ja |

## Unterschiede zu 2025

- **Fall 3:** Damals lautete die Meldung „Passwort ungültig“. Damit konnte man herausfinden,
  welche E-Mail-Adressen ein Konto haben. Jetzt ist die Meldung in beiden Fällen gleich.
- **Fall 8:** Damals wurden die Rechte nur im Frontend geprüft. Jetzt prüft der Server jede Anfrage.
