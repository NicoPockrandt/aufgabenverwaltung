<?php
declare(strict_types=1);

/** GET /api/statistik: Zahlen für die Übersicht im Adminbereich, nur für Admins */
function statistik(): never
{
    adminErforderlich();
    $db = Database::connection();

    // COUNT(*) zählt Zeilen. fetchColumn() holt nur den einen Wert statt einer ganzen Zeile.
    $aufgaben = (int) $db->query('SELECT COUNT(*) FROM task')->fetchColumn();

    // Nur abgegebene Antworten, keine angefangenen Aufgaben.
    $antworten = (int) $db->query('SELECT COUNT(*) FROM answer WHERE answer_at IS NOT NULL')->fetchColumn();

    // Außen doppelte Anführungszeichen, weil der Rollenname im SQL schon einfache braucht.
    $teilnehmer = (int) $db->query("SELECT COUNT(*) FROM user u JOIN role r ON r.role_id = u.role_id WHERE r.name = 'User'")->fetchColumn();
    $admins = (int) $db->query("SELECT COUNT(*) FROM user u JOIN role r ON r.role_id = u.role_id WHERE r.name = 'Admin'")->fetchColumn();

    antwort([
        'aufgaben' => $aufgaben,
        'antworten' => $antworten,
        'teilnehmer' => $teilnehmer,
        'admins' => $admins,
    ]);
}
