<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    /** Baut die Verbindung beim ersten Aufruf auf und verwendet sie danach weiter. */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $datei = __DIR__ . '/../config.php';
            if (!is_file($datei)) {
                throw new RuntimeException('backend/config.php fehlt.');
            }
            $config = require $datei;

            self::$pdo = new PDO(
                sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                    $config['host'],
                    $config['port'],
                    $config['database']
                ),
                $config['username'],
                $config['password'],
                [
                    // Fehler als Exception melden statt sie zu verschlucken
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    // Ergebnisse als Array mit Spaltennamen
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // echte Prepared Statements der Datenbank nutzen
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }

        return self::$pdo;
    }
}
