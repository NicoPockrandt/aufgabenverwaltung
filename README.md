# Digitale Aufgabenverwaltung

Neuaufbau meines IHK-Abschlussprojekts von 2025. Der Originalcode ging durch einen
Datenverlust verloren. Grundlage sind Dokumentation, Mockups, Screenshots und
Datenbankentwurf von damals.

Teilnehmer bearbeiten Aufgaben digital statt auf Papier: PDF ansehen, Lösung als PDF
hochladen. Ausbilder verwalten Aufgaben und Benutzer, sehen die Antworten ein und haben
eine Übersicht mit den wichtigsten Zahlen.

## Screenshots

**Aufgabe bearbeiten:** oben die Aufgabe als PDF, darunter die eigene Antwort

![Aufgabenseite mit PDF und abgegebener Antwort](doku/screenshots/aufgabe.png)

**Übersicht für Ausbilder**

![Übersicht mit Anzahl der Aufgaben, Antworten und Benutzer](doku/screenshots/admin_uebersicht.png)

<details>
<summary>Weitere Ansichten</summary>

**Aufgabenliste der Teilnehmer**

![Dashboard mit sechs Aufgaben](doku/screenshots/dashboard.png)

**Aufgaben verwalten**

![Formular für neue Aufgaben und Liste aller Aufgaben](doku/screenshots/admin_aufgaben.png)

**Antworten einsehen**

![Tabelle mit Teilnehmer, Aufgabe, Abgabe und Bearbeitungszeit](doku/screenshots/admin_antworten.png)

**Benutzer verwalten**

![Tabelle mit Rolle und Status der Benutzer](doku/screenshots/admin_benutzer.png)

</details>

## Technik

- **Frontend:** Vue.js 3, Vite, Tailwind CSS, DaisyUI, Axios
- **Backend:** REST-API in PHP ohne Framework, PDO
- **Datenbank:** MySQL oder MariaDB

## Entstehung

Der Neuaufbau ist mit KI-Unterstützung entstanden: Oberfläche und Grundgerüst mit Claude.
Zentrale Teile des Backends habe ich selbst programmiert, unter anderem Registrierung,
Login, Adminprüfung und das Speichern von Aufgaben und Antworten. Claude hat dabei zum Teil
Vorgaben gemacht. Den Code von Claude habe ich geprüft und getestet.

## Einrichten (Windows mit XAMPP)

Voraussetzungen: Node.js ab Version 22.12 (oder 20.19) und XAMPP mit PHP ab Version 8.1.
Der Projektpfad darf kein `#` enthalten, sonst bricht Vite beim Bauen ab.

1. In XAMPP **MySQL** und **Apache** starten (Apache nur für phpMyAdmin).
2. In phpMyAdmin unter **Importieren** die Datei `datenbank/schema.sql` ausführen.
3. Empfohlen: In phpMyAdmin unter **SQL** einen eigenen Datenbankbenutzer anlegen
   (Passwort anpassen):

   ```sql
   CREATE USER 'aufgaben_app'@'127.0.0.1' IDENTIFIED BY 'eigenes-passwort';
   GRANT SELECT, INSERT, UPDATE, DELETE ON aufgabenverwaltung.* TO 'aufgaben_app'@'127.0.0.1';
   ```

   Nur zum lokalen Testen geht auch `root` ohne Passwort.

4. `backend/config.example.php` als `backend/config.php` kopieren und dort Benutzer und
   Passwort eintragen.
5. Backend starten, im Projektordner:

   ```powershell
   C:\xampp\php\php.exe -S localhost:8000 backend/public/index.php
   ```

6. Frontend starten, in einem zweiten Terminal:

   ```powershell
   cd frontend
   npm install
   npm run dev
   ```

7. <http://localhost:5173> öffnen. Unter <http://localhost:5173/api/health> muss
   `"status":"ok"` stehen, dann arbeiten Frontend, Backend und Datenbank zusammen.

## Stand

- [x] 1. Grundgerüst: Startseite, Hell/Dunkel, Datenbank, API-Verbindung
- [x] 2. Registrieren, Login, Rollen (mit Prüfung auf dem Server)
- [x] 3. Aufgaben ansehen und Antworten als PDF hochladen
- [x] 4. Admin: Aufgaben, Benutzer, Antworten, Statistik
- [x] 5. Tests nach dem Testplan von 2025, siehe [Testprotokoll](doku/testprotokoll.md)
