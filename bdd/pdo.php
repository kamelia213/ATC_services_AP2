<?php
// Connexion à la base de données avec PDO.
// Les identifiants sont lus depuis le fichier .env.

$envPath = __DIR__ . '/../.env';

if (!file_exists($envPath)) {
    die("Fichier .env introuvable.");
}

$config = parse_ini_file($envPath);

$host = $config['DB_HOST'] ?? 'localhost';
$dbname = $config['DB_NAME'] ?? '';
$user = $config['DB_USER'] ?? '';
$password = $config['DB_PASSWORD'] ?? '';

try {
    $bdd = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}
?>