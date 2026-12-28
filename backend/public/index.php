<?php
declare(strict_types=1);

// Einstiegspunkt der REST-API: Jede Anfrage an /api/... landet hier.
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/login.php';
require __DIR__ . '/../src/rechte.php';
require __DIR__ . '/../src/aufgaben.php';
require __DIR__ . '/../src/antworten.php';
require __DIR__ . '/../src/benutzer.php';
require __DIR__ . '/../src/statistik.php';

// Die Session merkt sich auf dem Server, wer angemeldet ist.
// Der Browser bekommt nur ein Cookie mit einer zufälligen ID.
session_start([
    'use_strict_mode' => true,  // nur Session-IDs annehmen, die der Server erzeugt hat
    'cookie_httponly' => true,  // JavaScript kommt nicht an das Cookie
    'cookie_samesite' => 'Lax', // andere Webseiten können damit keine POST-Anfragen stellen
]);

/** Sendet eine JSON-Antwort und beendet die Anfrage. */
function antwort(array $daten, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($daten, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

/** Liest das JSON, das das Frontend mitschickt, als Array ein. */
function eingabe(): array
{
    $daten = json_decode(file_get_contents('php://input'), true);
    if (!is_array($daten)) {
        antwort(['fehler' => 'Ungültiges JSON'], 400);
    }
    return $daten;
}

/** Holt ein Textfeld aus der Eingabe. Fehlt es, kommt ein leerer Text zurück. */
function feld(array $daten, string $name): string
{
    $wert = $daten[$name] ?? '';
    return is_string($wert) ? $wert : '';
}

$methode = $_SERVER['REQUEST_METHOD'];
$pfad = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    // Methode und Pfad entscheiden, welcher Endpunkt zuständig ist.
    switch ("$methode $pfad") {
        case 'GET /api/health':
            $rollen = Database::connection()
                ->query('SELECT name FROM role ORDER BY role_id')
                ->fetchAll(PDO::FETCH_COLUMN);
            antwort(['status' => 'ok', 'rollen' => $rollen]);

        case 'POST /api/register':
            registrieren(eingabe());

        case 'POST /api/login':
            anmelden(eingabe());

        case 'POST /api/logout':
            abmelden();

        // Fragt ab, wer gerade angemeldet ist (null = niemand)
        case 'GET /api/me':
            antwort(['benutzer' => aktuellerBenutzer()]);

        case 'GET /api/aufgaben':
            aufgabenAuflisten();

        case 'POST /api/aufgaben':
            aufgabeAnlegen();

        case 'PATCH /api/aufgaben':
            aufgabeUmbenennen(eingabe());

        case 'DELETE /api/aufgaben':
            aufgabeLoeschen();

        case 'GET /api/aufgaben/pdf':
            aufgabePdf();

        case 'POST /api/antworten/start':
            antwortStarten(eingabe());

        case 'POST /api/antworten':
            antwortHochladen();

        case 'GET /api/antworten':
            antwortenAuflisten();

        case 'GET /api/antworten/pdf':
            antwortPdf();

        case 'GET /api/benutzer':
            benutzerAuflisten();

        case 'PATCH /api/benutzer':
            benutzerAendern(eingabe());

        case 'GET /api/statistik':
            statistik();

        default:
            antwort(['fehler' => 'Endpunkt nicht gefunden'], 404);
    }
} catch (Throwable $e) {
    // Details nur ins Server-Log, nie an den Browser.
    error_log((string) $e);
    antwort(['fehler' => 'Interner Serverfehler'], 500);
}
