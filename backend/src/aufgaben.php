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
