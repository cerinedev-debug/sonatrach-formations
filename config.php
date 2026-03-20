<?php
// ============================================
//  Configuration base de données
// ============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'sonatrach_formations');
define('DB_USER', 'root');
define('DB_PASS', '');          // Changer si vous avez un mot de passe
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'SONATRACH — Gestion des Formations');
define('APP_VERSION', '1.0');

// ============================================
//  Connexion PDO (singleton)
// ============================================
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:2rem;color:#F97316;background:#0F1117">
                <h2>Erreur de connexion à la base de données</h2>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
                <p>Vérifiez vos paramètres dans <code>includes/config.php</code></p>
                </div>');
        }
    }
    return $pdo;
}
