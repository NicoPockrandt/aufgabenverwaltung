<?php
declare(strict_types=1);

/**
 * POST /api/register
 * Legt ein neues Benutzerkonto an.
 *
 * 201 = angelegt, 422 = Eingaben fehlerhaft (Meldungen stehen unter "felder")
 */
function registrieren(array $daten): never
{
    $vorname  = trim(feld($daten, 'vorname'));
    $nachname = trim(feld($daten, 'nachname'));
    $username = trim(feld($daten, 'username'));
    $email    = trim(feld($daten, 'email'));
    $passwort = feld($daten, 'passwort'); // nicht trimmen: Leerzeichen sind erlaubt

    // Hier sammeln wir alle Fehler: Feldname => Meldung
    $fehler = [];

    if ($vorname === '' || mb_strlen($vorname) > 45) {
        $fehler['vorname'] = 'Bitte einen Vornamen mit höchstens 45 Zeichen eingeben.';
    }
    if ($nachname === '' || mb_strlen($nachname) > 45) {
        $fehler['nachname'] = 'Bitte einen Nachnamen mit höchstens 45 Zeichen eingeben.';
    }

    // Erst das Format prüfen, dann in der Datenbank nachsehen, ob es die Adresse schon gibt.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $fehler['email'] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
    } else {
        // Prepared Statement: Der Platzhalter :email trennt Befehl und Daten,
        // deshalb kann niemand über das Formular eigenes SQL einschleusen.
        $abfrage = Database::connection()->prepare('SELECT 1 FROM user WHERE email = :email');
        $abfrage->execute(['email' => $email]);
        if ($abfrage->fetch() !== false) {
            $fehler['email'] = 'Diese E-Mail-Adresse ist bereits vergeben.';
        }
    }

    // Gleiches Vorgehen wie bei der E-Mail: erst die Länge, dann die Datenbank.
    if ($username === '' || mb_strlen($username) > 45) {
        $fehler['username'] = "Bitte einen Usernamen mit höchstens 45 Zeichen eingeben.";
    } else {
        $abfrage = Database::connection()->prepare('SELECT 1 FROM user WHERE username = :username');
        $abfrage->execute(['username' => $username]);
        if ($abfrage->fetch() !== false) {
            $fehler['username'] = 'Dieser Username ist bereits vergeben.';
        }
    }

    // mb_strlen zählt Zeichen, strlen zählt Bytes. Die Obergrenze sind 72 Bytes,
    // weil bcrypt (steckt hinter PASSWORD_DEFAULT) alles danach ignoriert.
    if (mb_strlen($passwort) < 8 || strlen($passwort) > 72) {
        $fehler['passwort'] = 'Bitte gib mindestens 8 Zeichen und höchstens 72 Zeichen ein.';
    }

    // Alle Fehler auf einmal melden, damit man nicht Feld für Feld nachbessern muss.
    if ($fehler !== []) {
        antwort(['fehler' => 'Bitte prüfe deine Eingaben.', 'felder' => $fehler], 422);
    }

    // Nur den Hash speichern, nie das Passwort selbst. Aus dem Hash lässt es sich nicht zurückrechnen.
    $hash = password_hash($passwort, PASSWORD_DEFAULT);

    // Rolle (User), Status (aktiv) und Registrierungsdatum setzt die Datenbank selbst.
    $speichern = Database::connection()->prepare(
        'INSERT INTO user (first_name, last_name, username, email, password)
        VALUES (:vorname, :nachname, :username, :email, :hash)'
    );
    $speichern->execute([
        'vorname' => $vorname,
        'nachname' => $nachname,
        'username' => $username,
        'email' => $email,
        'hash' => $hash
    ]);

    antwort(['meldung' => 'Dein Benutzerkonto wurde angelegt.'], 201);
}
