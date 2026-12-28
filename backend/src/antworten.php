<?php
declare(strict_types=1);

/**
 * POST /api/antworten/start: Ein Teilnehmer öffnet eine Aufgabe.
 * Beim ersten Öffnen entsteht der Eintrag in answer, started_at setzt die Datenbank selbst.
 */
function antwortStarten(array $daten): never
{
    $benutzer = anmeldungErforderlich();
    $db = Database::connection();

    $abfrage = $db->prepare('SELECT task_id, name FROM task WHERE task_id = :id');
    $abfrage->execute(['id' => (int) feld($daten, 'task_id')]);
    $aufgabe = $abfrage->fetch();
    if ($aufgabe === false) {
        antwort(['fehler' => 'Diese Aufgabe gibt es nicht.'], 404);
    }

    // IGNORE: Gibt es den Eintrag schon, passiert nichts und die Startzeit bleibt erhalten.
    $db->prepare('INSERT IGNORE INTO answer (user_id, task_id) VALUES (:user, :aufgabe)')
        ->execute(['user' => $benutzer['user_id'], 'aufgabe' => $aufgabe['task_id']]);

    // Was wurde schon abgegeben? LEFT JOIN, weil es am Anfang noch keine Datei gibt.
    $abfrage = $db->prepare(
        'SELECT a.started_at, a.answer_at, f.answer_file_name
         FROM answer a
         LEFT JOIN answer_file f ON f.answer_id = a.answer_id
         WHERE a.user_id = :user AND a.task_id = :aufgabe'
    );
    $abfrage->execute(['user' => $benutzer['user_id'], 'aufgabe' => $aufgabe['task_id']]);

    antwort(['aufgabe' => $aufgabe, 'antwort' => $abfrage->fetch()]);
}

/** POST /api/antworten: Antwort als PDF abgeben. Erneutes Hochladen ersetzt die alte Datei. */
function antwortHochladen(): never
{
    $benutzer = anmeldungErforderlich();
    $aufgabeId = (int) feld($_POST, 'task_id');
    $db = Database::connection();

    $dateiFehler = pdfFehler($_FILES['datei'] ?? null);
    if ($dateiFehler !== null) {
        antwort(['fehler' => $dateiFehler], 422);
    }

    $abfrage = $db->prepare('SELECT a.answer_id, f.answer_file_path
            FROM answer a
            LEFT JOIN answer_file f ON f.answer_id = a.answer_id
            WHERE a.user_id = :user AND a.task_id = :aufgabe');
    $abfrage->execute([
        'user' => $benutzer['user_id'],
        'aufgabe' => $aufgabeId
    ]);
    $antwort=$abfrage->fetch();

    if ($antwort === false) {
        antwort(['fehler' => 'Bitte öffne die Aufgabe zuerst.'], 404);
    }

    $pfad = pdfSpeichern($_FILES['datei'], 'antworten');
    $dateiname = mb_substr($_FILES['datei']['name'], 0, 255);

    $db->beginTransaction();
    try {
        $abfrage=$db->prepare('INSERT INTO answer_file (answer_id, answer_file_name, answer_file_path)
                VALUES (:id, :name, :pfad)
                ON DUPLICATE KEY UPDATE
                    answer_file_name = VALUES(answer_file_name),
                    answer_file_path = VALUES(answer_file_path),
                    uploaded_at = NOW()');
        $abfrage->execute([
            'id' => $antwort['answer_id'],
            'name' => $dateiname,
            'pfad' => $pfad
        ]);

        // TODO 3: Den Zeitpunkt der Abgabe merken.
        //         UPDATE answer SET answer_at = NOW() WHERE answer_id = :id
        $abfrage=$db->prepare('UPDATE answer SET answer_at = NOW() WHERE answer_id = :id');
        $abfrage->execute(['id' => $antwort['answer_id']]);
        

        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        unlink(UPLOAD_ORDNER . '/' . $pfad);
        throw $e;
    }

    // Die ersetzte Datei erst jetzt löschen: Geht vorher etwas schief, ist die alte noch da.
    if ($antwort['answer_file_path'] !== null && is_file(UPLOAD_ORDNER . '/' . $antwort['answer_file_path'])) {
        unlink(UPLOAD_ORDNER . '/' . $antwort['answer_file_path']);
    }

    antwort(['meldung' => 'Deine Antwort wurde abgegeben.'], 201);
}
