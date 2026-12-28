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

    // Beispiel für TODO 1: erst das Format prüfen, dann in der Datenbank nachsehen.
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
    // TODO 1: Username prüfen, nach dem Muster der E-Mail.
    //         - nicht leer und höchstens 45 Zeichen
    //         - noch nicht in der Tabelle user vorhanden
    //         Meldung kommt in $fehler['username']
    if ($username === '' || mb_strlen($username) > 45) {
        $fehler['username'] = "Bitte einen Usernamen mit höchstens 45 Zeichen eingeben.";
    } else {
        // Prepared Statement: Der Platzhalter :username trennt Befehl und Daten,
        // deshalb kann niemand über das Formular eigenes SQL einschleusen.
        $abfrage = Database::connection()->prepare('SELECT 1 FROM user WHERE username = :username');
        $abfrage->execute(['username' => $username]);
        if ($abfrage->fetch() !== false) {
            $fehler['username'] = 'Dieser Username ist bereits vergeben.';
        }
    }
    // TODO 2: Passwort prüfen.
    //         - mindestens 8 und höchstens 72 Zeichen, Länge mit strlen($passwort)
    //         Meldung kommt in $fehler['passwort']
    if (mb_strlen($passwort) < 8 || strlen($passwort) > 72) {
        $fehler['passwort'] = 'Bitte gib mindestens 8 Zeichen und höchsten 72 Zeichen ein.';
    }
    if ($fehler !== []) {
        antwort(['fehler' => 'Bitte prüfe deine Eingaben.', 'felder' => $fehler], 422);
    }

    // TODO 3: Passwort hashen und das Ergebnis in $hash speichern.
    //         Hilfe: password_hash($passwort, PASSWORD_DEFAULT)
    $hash = password_hash($passwort, PASSWORD_DEFAULT);

    // TODO 4: Benutzer speichern, wieder mit prepare() und execute().
    //         INSERT INTO user (first_name, last_name, username, email, password)
    //         VALUES (:vorname, :nachname, :username, :email, :hash)
    //         Rolle und Registrierungsdatum setzt die Datenbank selbst.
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

    // Wenn TODO 1 bis 4 fertig sind: diese Zeile löschen und die darunter aktivieren.
    //antwort(['fehler' => 'Die Registrierung ist noch nicht fertig programmiert.'], 501);
    antwort(['meldung' => 'Dein Benutzerkonto wurde angelegt.'], 201);
}
