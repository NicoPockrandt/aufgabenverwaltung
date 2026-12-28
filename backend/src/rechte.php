<?php

declare(strict_types=1);

// Rechteprüfung auf dem Server. Jeder geschützte Endpunkt ruft zuerst eine dieser
// beiden Funktionen auf. Fehlt die Berechtigung, endet die Anfrage sofort.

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
    $benutzer = anmeldungErforderlich();

    if ($benutzer['rolle'] !== 'Admin') {
        antwort(['fehler' => "Dafür brauchst du Adminrechte."], 403);
    }

    return $benutzer;
}
