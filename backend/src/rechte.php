<?php

declare(strict_types=1);

// Rechteprüfung auf dem Server. Jeder geschützte Endpunkt ruft zuerst eine dieser
// Funktionen auf. Fehlt die Berechtigung, endet die Anfrage sofort.

/** Nur für angemeldete Benutzer. Gibt den Benutzer zurück. */
function anmeldungErforderlich(): array
{
    $benutzer = aktuellerBenutzer();
    if ($benutzer === null) {
        antwort(['fehler' => 'Bitte melde dich zuerst an.'], 401);
    }
    return $benutzer;
}

/** Nur für Admins. Gibt den Admin zurück. */
function adminErforderlich(): array
{
    $benutzer = anmeldungErforderlich(); // ohne Login geht es hier schon nicht weiter

    if ($benutzer['rolle'] !== 'Admin') {
        antwort(['fehler' => "Dafür brauchst du Adminrechte."], 403);
    }

    return $benutzer;
}

/**
 * Für Adressen, die der Browser direkt öffnet: ohne Login zur Login-Seite statt JSON-Meldung.
 * Prüft nur, ob jemand angemeldet ist. Für Adminseiten zusätzlich adminErforderlich() aufrufen.
 */
function loginSeiteWennAbgemeldet(): void
{
    if (aktuellerBenutzer() === null) {
        header('Location: /login');
        exit; // ohne exit würde PHP weiterlaufen und die Daten trotzdem mitschicken
    }
}
