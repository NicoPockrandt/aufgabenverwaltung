<?php

declare(strict_types=1);

const UPLOAD_ORDNER = __DIR__ . '/../uploads';
const MAX_PDF_BYTES = 10 * 1024 * 1024; // 10 MB

/** GET /api/aufgaben: alle Aufgaben, für jeden angemeldeten Benutzer */
function aufgabenAuflisten(): never
{
    anmeldungErforderlich();

    // Keine Eingabe von außen, deshalb reicht query() ohne Platzhalter.
    // Der JOIN holt zu jeder Aufgabe die passende Datei dazu.
    $aufgaben = Database::connection()->query('SELECT t.task_id, t.name, f.file_name, f.uploaded_at 
    FROM task t 
    JOIN task_file f ON f.task_file_id = t.task_file_id 
    ORDER BY t.task_id')
        ->fetchAll();

    antwort(['aufgaben' => $aufgaben]);
}

/** POST /api/aufgaben: neue Aufgabe mit PDF anlegen, nur für Admins */
function aufgabeAnlegen(): never
{
    $admin = adminErforderlich(); // die ID des Admins wird unten als Ersteller gespeichert

    // Dateien kommen nicht als JSON an, sondern über $_POST und $_FILES.
    $name = trim(feld($_POST, 'name'));
    $fehler = [];
    if ($name === '' || mb_strlen($name) > 100) {
        $fehler['name'] = 'Bitte einen Namen mit höchstens 100 Zeichen eingeben.';
    }
    $dateiFehler = pdfFehler($_FILES['datei'] ?? null);
    if ($dateiFehler !== null) {
        $fehler['datei'] = $dateiFehler;
    }
    if ($fehler !== []) {
        antwort(['fehler' => 'Bitte prüfe deine Eingaben.', 'felder' => $fehler], 422);
    }

    $pfad = pdfSpeichern($_FILES['datei'], 'aufgaben');
    $db = Database::connection();

    // Transaktion: Entweder klappen beide INSERTs oder keiner.
    // So entsteht nie ein halber Eintrag.
    $db->beginTransaction();
    try {
        $speichern = $db->prepare('INSERT INTO task_file (file_name, file_path) VALUES (:name, :pfad)');
        $speichern->execute([
            'name' => mb_substr($_FILES['datei']['name'], 0, 255),
            'pfad' => $pfad,
        ]);
        $dateiId = (int) $db->lastInsertId(); // die ID, die die Datenbank gerade vergeben hat

        // Erst jetzt die Aufgabe, weil sie die ID der Datei braucht.
        $speichern = $db->prepare('INSERT INTO task (name, creator_user_id, task_file_id)
                VALUES (:name, :admin, :datei)');
        $speichern->execute([
            'name' => $name,
            'admin' => $admin['user_id'],
            'datei' => $dateiId
        ]);
        $db->commit();
    } catch (Throwable $e) {
        // Alles rückgängig machen, auch die schon gespeicherte Datei.
        $db->rollBack();
        unlink(UPLOAD_ORDNER . '/' . $pfad);
        throw $e;
    }

    antwort(['meldung' => 'Die Aufgabe wurde angelegt.'], 201);
}

/** PATCH /api/aufgaben: eine Aufgabe umbenennen, nur für Admins */
function aufgabeUmbenennen(array $daten): never
{
    adminErforderlich();

    $id = (int) feld($daten, 'task_id');
    $name = trim(feld($daten, 'name'));
    if ($name === '' || mb_strlen($name) > 100) {
        antwort(['fehler' => 'Bitte einen Namen mit höchstens 100 Zeichen eingeben.'], 422);
    }

    // TODO 1: Den neuen Namen speichern, mit prepare() und execute().
    //         - UPDATE auf die Tabelle task, Spalte name
    //         - Nur bei der Aufgabe mit dieser task_id
    //         Das SQL schreibst du diesmal selbst. Vorlage: das UPDATE in benutzer.php
    $speichern = Database::connection()->prepare(
        'UPDATE task SET name = :name WHERE task_id = :id'
    );
    $speichern->execute([
        'name' => $name,
        'id' => $id
    ]);

    // Wenn TODO 1 fertig ist: diese Zeile löschen und die darunter aktivieren.
    //antwort(['fehler' => 'Das Umbenennen ist noch nicht fertig programmiert.'], 501);
    antwort(['meldung' => 'Die Aufgabe wurde umbenannt.']);
}

/** DELETE /api/aufgaben?id=3: eine Aufgabe samt allen Antworten löschen, nur für Admins */
function aufgabeLoeschen(): never
{
    adminErforderlich();
    $id = (int) feld($_GET, 'id');
    $db = Database::connection();

    $abfrage = $db->prepare('SELECT f.task_file_id, f.file_path
                             FROM task t
                             JOIN task_file f ON f.task_file_id = t.task_file_id
                             WHERE t.task_id = :id');
    $abfrage->execute(['id' => $id]);
    $datei = $abfrage->fetch();
    if ($datei === false) {
        antwort(['fehler' => 'Diese Aufgabe gibt es nicht.'], 404);
    }

    // Die Pfade der Antwort-PDFs vorher merken: Mit der Aufgabe verschwinden auch
    // die Einträge in answer und answer_file (ON DELETE CASCADE), die Dateien aber nicht.
    $abfrage = $db->prepare('SELECT f.answer_file_path
                             FROM answer a
                             JOIN answer_file f ON f.answer_id = a.answer_id
                             WHERE a.task_id = :id');
    $abfrage->execute(['id' => $id]);
    $pfade = $abfrage->fetchAll(PDO::FETCH_COLUMN);
    $pfade[] = $datei['file_path'];

    $db->beginTransaction();
    try {
        $loeschen = $db->prepare('DELETE FROM task WHERE task_id = :id');
        $loeschen->execute(['id' => $id]);
        $loeschen = $db->prepare('DELETE FROM task_file WHERE task_file_id = :id');
        $loeschen->execute(['id' => $datei['task_file_id']]);

        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }

    // Dateien erst löschen, wenn die Datenbank fertig ist. Sie lassen sich nicht zurückrollen.
    foreach ($pfade as $pfad) {
        if (is_file(UPLOAD_ORDNER . '/' . $pfad)) {
            unlink(UPLOAD_ORDNER . '/' . $pfad);
        }
    }

    antwort(['meldung' => 'Die Aufgabe wurde gelöscht.']);
}

/** GET /api/aufgaben/pdf?id=3: die PDF einer Aufgabe, für jeden angemeldeten Benutzer */
function aufgabePdf(): never
{
    // Diese Adresse öffnet der Browser direkt, deshalb Login-Seite statt JSON-Meldung.
    loginSeiteWennAbgemeldet();

    $id = (int) feld($_GET, 'id'); // was hinter ?id= in der Adresse steht
    $db = Database::connection();

    // Die ID kommt von außen, deshalb prepare() mit Platzhalter.
    $abfrage = $db->prepare('SELECT f.file_name, f.file_path
                        FROM task t
                        JOIN task_file f ON f.task_file_id = t.task_file_id
                        WHERE t.task_id = :id');
    $abfrage->execute([
        'id' => $id
    ]);
    $datei = $abfrage->fetch(); // eine Zeile als Array oder false

    if ($datei === false) {
        antwort(['fehler' => 'Diese Aufgabe gibt es nicht.'], 404);
    }

    pdfSenden($datei['file_path'], $datei['file_name']);
}

/** Schickt eine PDF aus dem Upload-Ordner an den Browser und beendet die Anfrage. */
function pdfSenden(string $pfad, string $anzeigename): never
{
    $datei = UPLOAD_ORDNER . '/' . $pfad;
    if (!is_file($datei)) {
        throw new RuntimeException("Datei fehlt im Upload-Ordner: $pfad");
    }
    header('Content-Type: application/pdf');
    header('Content-Length: ' . filesize($datei));
    header('X-Content-Type-Options: nosniff'); // der Browser soll den Dateityp nicht selbst raten
    // inline = im Browser anzeigen statt herunterladen. rawurlencode macht Umlaute im Namen möglich.
    header("Content-Disposition: inline; filename*=UTF-8''" . rawurlencode($anzeigename));
    readfile($datei);
    exit;
}

/** Prüft eine hochgeladene Datei. Gibt eine Meldung zurück oder null, wenn alles passt. */
function pdfFehler(?array $datei): ?string
{
    $code = $datei['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
        return 'Die Datei ist zu groß.';
    }
    if ($code !== UPLOAD_ERR_OK) {
        return 'Bitte eine PDF-Datei auswählen.';
    }
    if ($datei['size'] > MAX_PDF_BYTES) {
        return 'Die Datei darf höchstens 10 MB groß sein.';
    }
    // Die Endung .pdf kann jeder an eine Datei hängen. Echte PDFs beginnen mit "%PDF-".
    if (file_get_contents($datei['tmp_name'], false, null, 0, 5) !== '%PDF-') {
        return 'Das ist keine gültige PDF-Datei.';
    }
    return null;
}

/** Speichert die PDF unter einem zufälligen Namen und gibt den Pfad im Upload-Ordner zurück. */
function pdfSpeichern(array $datei, string $ordner): string
{
    $ziel = UPLOAD_ORDNER . '/' . $ordner;
    if (!is_dir($ziel)) {
        mkdir($ziel, 0775, true);
    }
    // Eigener Name statt des Originalnamens: nichts wird überschrieben,
    // und niemand kann über den Dateinamen in andere Ordner schreiben.
    $pfad = $ordner . '/' . bin2hex(random_bytes(16)) . '.pdf';
    if (!move_uploaded_file($datei['tmp_name'], UPLOAD_ORDNER . '/' . $pfad)) {
        throw new RuntimeException('Die Datei konnte nicht gespeichert werden.');
    }
    return $pfad;
}
