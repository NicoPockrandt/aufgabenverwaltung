<?php
// Vorlage: Datei als config.php kopieren und dort anpassen.
// config.php steht in .gitignore, damit Zugangsdaten nie auf GitHub landen.
// root ohne Passwort ist der XAMPP-Standard und nur lokal in Ordnung.
return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'database' => 'aufgabenverwaltung',
    'username' => 'root',
    'password' => '',
];
