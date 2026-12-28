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
 * Für Adressen, die der Browser direkt öffnet: ohne Login zur Fehlerseite statt JSON-Meldung.
 * Die Fehlerseite leitet nach fünf Sekunden zum Login weiter.
 * Prüft nur, ob jemand angemeldet ist. Für Adminseiten zusätzlich adminErforderlich() aufrufen.
 */
function loginSeiteWennAbgemeldet(): void
{
    if (aktuellerBenutzer() === null) {
        header('Location: /fehler/401');
        exit; // ohne exit würde PHP weiterlaufen und die Daten trotzdem mitschicken
    }
}

/**
 * Schickt den Browser zur Fehlerseite im Frontend, z. B. fehlerSeite(404).
 * Nur für Adressen, die der Browser direkt öffnet. Axios würde der Weiterleitung folgen
 * und sie für einen Erfolg halten, deshalb bekommt Axios weiter JSON mit 401, 403 oder 404.
 * never heißt: Danach läuft kein Code mehr weiter, weil die Funktion immer mit exit endet.
 */
function fehlerSeite(int $code): never
{
    header('Location: /fehler/' . $code);
    exit; // ohne exit würde PHP weiterlaufen und die Daten trotzdem mitschicken
}
