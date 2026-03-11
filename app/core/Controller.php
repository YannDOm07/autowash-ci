<?php
/**
 * Controller de base - AutoWash CI
 */
abstract class Controller
{

    protected Database $db;
    protected array $data = [];

    public function __construct()
    {
        Auth::startSession();
        $this->db = Database::getInstance();
    }

    // Charger une vue
    protected function view(string $view, array $data = [], string $layout = 'admin'): void
    {
        extract($data);
        $viewFile = VIEW_PATH . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die('Vue introuvable : ' . $viewFile);
        }

        $content = $viewFile; // La vue sera incluse dans le layout

        $layoutFile = VIEW_PATH . 'layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require_once $layoutFile;
        } else {
            require_once $viewFile;
        }
    }

    // Réponse JSON (pour les API AJAX)
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    // Redirection
    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit();
    }

    // Vérification POST
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // Récupération safe des données POST
    protected function post(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    // Récupération safe des données GET
    protected function get(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    // Sanitize input
    protected function sanitize(?string $input): string
    {
        if ($input === null)
            return '';
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    // Messages flash
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
