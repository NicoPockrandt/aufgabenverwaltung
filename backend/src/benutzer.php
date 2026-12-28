<?php
declare(strict_types=1);

/** GET /api/benutzer: alle Benutzerkonten, nur für Admins */
function benutzerAuflisten(): never
{
    adminErforderlich();

    // Spalten einzeln nennen statt SELECT *: Der Passwort-Hash darf den Server nicht verlassen.
    $db=Database::connection();
    $benutzer = $db->query('SELECT u.user_id, u.username, u.first_name,
    u.last_name, u.email, u.state, r.name AS rolle
    FROM user u
    JOIN role r ON u.role_id = r.role_id
    ORDER BY u.last_name')->fetchAll();
    antwort(['benutzer' => $benutzer]);
}

/** PATCH /api/benutzer: Rolle und Status eines Kontos ändern, nur für Admins */
function benutzerAendern(array $daten): never
{
    $admin = adminErforderlich();

    $id    = (int) feld($daten, 'user_id');
    $rolle = feld($daten, 'rolle');
    $aktiv = $daten['aktiv'] ?? null;

    // Nur bekannte Werte annehmen. Das Frontend kann jeder umgehen, den Server nicht.
    if (!in_array($rolle, ['Admin', 'User'], true) || !is_bool($aktiv)) {
        antwort(['fehler' => 'Ungültige Rolle oder ungültiger Status.'], 422);
    }

    // Schutz vor dem Aussperren: Sonst könnte sich der letzte Admin selbst sperren.
    if($id === $admin['user_id']) {
        antwort(['fehler' => 'Dein eigenes Konto kannst du nicht ändern.'],403);
    }

    // Das Unter-SELECT sucht die role_id zum Rollennamen heraus.
    // (int) macht aus true eine 1 und aus false eine 0, so wie es in state steht.
    $speichern = Database::connection()->prepare(
        'UPDATE user
         SET state = :status, role_id = (SELECT role_id FROM role WHERE name = :rolle)
         WHERE user_id = :id'
    );
    $speichern->execute([
        'status' => (int) $aktiv,
        'rolle' => $rolle,
        'id' => $id,
    ]);

    antwort(['meldung' => 'Die Änderung wurde gespeichert.']);
}
