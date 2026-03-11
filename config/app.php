<?php
// ===========================
// Configuration Application
// ===========================

define('APP_NAME', 'AutoWash CI');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '/projetWeb/');
define('ROOT_PATH', dirname(__DIR__) . '/');
define('APP_PATH', ROOT_PATH . 'app/');
define('VIEW_PATH', APP_PATH . 'views/');
define('PUBLIC_PATH', ROOT_PATH . 'public/');

// Points fidélité
define('POINTS_PER_1000_FCFA', 1);
define('BRONZE_THRESHOLD', 100);
define('SILVER_THRESHOLD', 250);
define('GOLD_THRESHOLD', 500);

// Niveaux de fidélité et récompenses
define('FIDELITE_NIVEAUX', [
    'bronze' => ['seuil' => 100, 'reward' => 'Lavage Simple gratuit', 'couleur' => '#CD7F32'],
    'silver' => ['seuil' => 250, 'reward' => 'Lavage Complet gratuit', 'couleur' => '#C0C0C0'],
    'gold'   => ['seuil' => 500, 'reward' => 'Nettoyage Moteur gratuit + Priorité sans RDV', 'couleur' => '#FFD700'],
]);

// Timezone Côte d'Ivoire (UTC+0)
date_default_timezone_set('Africa/Abidjan');

// Mode debug
define('DEBUG_MODE', true);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
