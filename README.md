# Digitale Aufgabenverwaltung

Neuaufbau meines IHK-Abschlussprojekts von 2025. Der Originalcode ging durch einen
Datenverlust verloren. Grundlage sind Dokumentation, Mockups, Screenshots und
Datenbankentwurf von damals.

Teilnehmer bearbeiten Aufgaben digital statt auf Papier: PDF ansehen, Lösung als PDF
hochladen. Ausbilder verwalten Aufgaben und Benutzer und sehen die Antworten ein.

## Technik

- **Frontend:** Vue.js 3, Vite, Tailwind CSS, DaisyUI, Axios
- **Backend:** REST-API in PHP ohne Framework, PDO
- **Datenbank:** MySQL oder MariaDB

## Einrichten (Windows mit XAMPP)

Voraussetzungen: Node.js ab Version 22.12 (oder 20.19) und XAMPP mit PHP ab Version 8.1.
Der Projektpfad darf kein `#` enthalten, sonst bricht Vite beim Bauen ab.

1. In XAMPP **MySQL** und **Apache** starten (Apache nur für phpMyAdmin).
2. In phpMyAdmin unter **Importieren** die Datei `datenbank/schema.sql` ausführen.
3. `backend/config.example.php` als `backend/config.php` kopieren.
4. Backend starten, im Projektordner:

   ```powershell
   C:\xampp\php\php.exe -S localhost:8000 backend/public/index.php
   ```

5. Frontend starten, in einem zweiten Terminal:

   ```powershell
   cd frontend
   npm install
   npm run dev
   ```

6. <http://localhost:5173> öffnen. Unter <http://localhost:5173/api/health> muss
   `"status":"ok"` stehen, dann arbeiten Frontend, Backend und Datenbank zusammen.

## Stand

- [x] 1. Grundgerüst: Startseite, Hell/Dunkel, Datenbank, API-Verbindung
- [x] 2. Registrieren, Login, Rollen (mit Prüfung auf dem Server)
- [ ] 3. Aufgaben ansehen und Antworten als PDF hochladen
- [ ] 4. Admin: Aufgaben, Benutzer, Antworten, Statistik
- [ ] 5. Tests nach dem Testplan von 2025, Abschluss
