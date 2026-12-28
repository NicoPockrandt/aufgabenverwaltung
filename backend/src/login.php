<?php
declare(strict_types=1);

/**
 * POST /api/login
 * 200 = angemeldet, 401 = E-Mail oder Passwort falsch, 403 = Konto gesperrt
 */
function anmelden(array $daten): never
{
    $email    = trim(feld($daten, 'email'));
    $passwort = feld($daten, 'passwort');

    // Benutzer mit dieser E-Mail laden. $benutzer ist danach ein Array oder false.
    $abfrage = Database::connection()->prepare('SELECT user_id, password, state FROM user WHERE email = :email');
    $abfrage->execute(['email' => $email]);
    $benutzer = $abfrage->fetch();

    // TODO 2: Abbrechen, wenn kein Benutzer gefunden wurde ODER das Passwort nicht stimmt.
    //         - gefunden?         $benutzer === false
    //         - Passwort richtig? password_verify($passwort, $benutzer['password'])
    //         Beide Fälle bekommen dieselbe Antwort:
    //         antwort(['fehler' => 'E-Mail oder Passwort ist falsch.'], 401);
    if($benutzer === false || !password_verify($passwort, $benutzer['password'])) {
        antwort(['fehler' => 'E-Mail oder Passwort ist falsch.'], 401);
    }

    if ((int) $benutzer['state'] !== 1) {
        antwort(['fehler' => 'Dein Konto ist gesperrt. Bitte wende dich an deinen Ausbilder.'], 403);
    }

    // Zeitpunkt des ersten Logins merken. Bei späteren Logins bleibt er unverändert.
    Database::connection()
        ->prepare('UPDATE user SET first_sign_in_at = NOW() WHERE user_id = :id AND first_sign_in_at IS NULL')
        ->execute(['id' => $benutzer['user_id']]);

    // Neue Session-ID nach dem Login, damit eine vorher untergeschobene ID wertlos ist.
    session_regenerate_id(true);
    $_SESSION['user_id'] = $benutzer['user_id'];

    antwort(['benutzer' => aktuellerBenutzer()]);
}

/** POST /api/logout */
function abmelden(): never
{
    $_SESSION = [];
    session_destroy();
    antwort(['meldung' => 'Du bist abgemeldet.']);
}

/**
 * Liefert den angemeldeten Benutzer oder null.
 * Rolle und Status kommen jedes Mal frisch aus der Datenbank: Wird jemand gesperrt
 * oder verliert die Adminrolle, gilt das sofort und nicht erst nach dem nächsten Login.
 */
function aktuellerBenutzer(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $abfrage = Database::connection()->prepare(
        'SELECT u.user_id, u.username, u.first_name, u.last_name, r.name AS rolle
         FROM user u
         JOIN role r ON r.role_id = u.role_id
         WHERE u.user_id = :id AND u.state = 1'
    );
    $abfrage->execute(['id' => $_SESSION['user_id']]);

    return $abfrage->fetch() ?: null;
}
