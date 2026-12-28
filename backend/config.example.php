<?php
// Vorlage für die Datenbankverbindung.
//
// 1. Diese Datei als config.php in denselben Ordner kopieren.
// 2. In config.php die eigenen Zugangsdaten eintragen.
//
// config.php steht in der .gitignore und gehört nicht ins Repository.
return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'database' => 'aufgabenverwaltung',
    'username' => 'DB_BENUTZER',
    'password' => 'DB_PASSWORT',
];