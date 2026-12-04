<?php

// Charge les variables locales du fichier .env sans dépendance tierce.
$environmentFile = dirname(__DIR__) . '/.env';

if (is_file($environmentFile)) {
    $environmentLines = file($environmentFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($environmentLines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        if (!preg_match('/^[A-Z_][A-Z0-9_]*$/', $name)) {
            continue;
        }

        if (strlen($value) >= 2 && ($value[0] === '"' && str_ends_with($value, '"') || $value[0] === "'" && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }

        if (getenv($name) === false) {
            putenv($name . '=' . $value);
        }
    }
}

$getEnvironmentValue = static function (string $name, string $default): string {
    $value = getenv($name);

    return $value === false ? $default : $value;
};

// Chemins communs utilisés par la couche MVC.
define('VIEWS_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR);

// Paramètres de connexion MySQL.
define('DB_HOST', $getEnvironmentValue('DB_HOST', 'localhost'));
define('DB_NAME', $getEnvironmentValue('DB_NAME', 'tomtroc'));
define('DB_USER', $getEnvironmentValue('DB_USER', 'root'));
define('DB_PASSWORD', $getEnvironmentValue('DB_PASSWORD', ''));
// Alias conservé pour rester proche des exercices précédents.
define('DB_PASS', DB_PASSWORD);

// La session est nécessaire aux routes de connexion, compte et messagerie.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}
