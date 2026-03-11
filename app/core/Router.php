<?php
/**
 * Router - AutoWash CI
 * Analyse l'URL et dispatche vers le bon contrôleur/méthode
 */
class Router
{

    private array $routes = [
        // Auth
        'GET' => [],
        'POST' => [],
    ];

    public function __construct()
    {
        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        // Auth
        $this->get('', 'AuthController', 'index');
        $this->get('login', 'AuthController', 'index');
        $this->post('login', 'AuthController', 'login');
        $this->get('logout', 'AuthController', 'logout');

        // Dashboard
        $this->get('dashboard', 'DashboardController', 'index');

        // Clients
        $this->get('clients', 'ClientController', 'index');
        $this->get('clients/create', 'ClientController', 'create');
        $this->post('clients/create', 'ClientController', 'store');
        $this->get('clients/show', 'ClientController', 'show');
        $this->get('clients/edit', 'ClientController', 'edit');
        $this->post('clients/edit', 'ClientController', 'update');
        $this->post('clients/delete', 'ClientController', 'delete');
        $this->get('clients/search', 'ClientController', 'search');

        // Véhicules
        $this->get('vehicules', 'VehiculeController', 'index');
        $this->get('vehicules/create', 'VehiculeController', 'create');
        $this->post('vehicules/create', 'VehiculeController', 'store');
        $this->get('vehicules/edit', 'VehiculeController', 'edit');
        $this->post('vehicules/edit', 'VehiculeController', 'update');
        $this->post('vehicules/delete', 'VehiculeController', 'delete');

        // Services
        $this->get('services', 'ServiceController', 'index');
        $this->get('services/create', 'ServiceController', 'create');
        $this->post('services/create', 'ServiceController', 'store');
        $this->get('services/edit', 'ServiceController', 'edit');
        $this->post('services/edit', 'ServiceController', 'update');
        $this->post('services/delete', 'ServiceController', 'delete');

        // Commandes
        $this->get('commandes', 'CommandeController', 'index');
        $this->get('commandes/create', 'CommandeController', 'create');
        $this->post('commandes/create', 'CommandeController', 'store');
        $this->get('commandes/show', 'CommandeController', 'show');
        $this->post('commandes/update-statut', 'CommandeController', 'updateStatut');
        $this->get('commandes/ticket', 'CommandeController', 'ticket');
        $this->get('commandes/planning', 'CommandeController', 'planning');

        // Paiements
        $this->get('paiements', 'PaiementController', 'index');
        $this->get('paiements/create', 'PaiementController', 'create');
        $this->post('paiements/create', 'PaiementController', 'store');
        $this->post('paiements/mobile-money', 'PaiementController', 'mobileMoney');
        $this->get('paiements/confirmer', 'PaiementController', 'confirmer');
        $this->post('paiements/confirmer', 'PaiementController', 'confirmer');
        $this->get('caisse/ouvrir', 'PaiementController', 'ouvrirCaisse');
        $this->post('caisse/ouvrir', 'PaiementController', 'ouvrirCaissePost');
        $this->post('caisse/fermer', 'PaiementController', 'fermerCaisse');

        // Fidélité
        $this->get('fidelite', 'FideliteController', 'index');
        $this->get('fidelite/client', 'FideliteController', 'client');
        $this->post('fidelite/echanger', 'FideliteController', 'echanger');

        // Reporting (admin only)
        $this->get('reporting', 'ReportingController', 'index');
        $this->get('reporting/api/stats', 'ReportingController', 'apiStats');

        // Rendez-vous
        $this->get('rendez-vous', 'CommandeController', 'rendezVous');
        $this->post('rendez-vous/create', 'CommandeController', 'storeRdv');

        // Portail Client
        $this->get('portail', 'PortailController', 'index');
        $this->get('portail/catalogue', 'PortailController', 'catalogue');
        $this->get('portail/rdv', 'PortailController', 'rdv');
        $this->post('portail/rdv', 'PortailController', 'storeRdv');
        $this->get('portail/mon-espace', 'PortailController', 'monEspace');
        $this->post('portail/mon-espace', 'PortailController', 'monEspace');
        $this->post('portail/payer-rdv', 'PortailController', 'payerRdv');
        $this->get('portail/deconnexion', 'PortailController', 'deconnexion');
        $this->post('portail/suivi', 'PortailController', 'suivi');
        $this->get('portail/inscription', 'PortailController', 'inscription');
        $this->post('portail/inscription', 'PortailController', 'storeInscription');
        $this->post('portail/ajouter-vehicule', 'PortailController', 'storeVehicule');

        // API AJAX
        $this->get('api/clients/search', 'ClientController', 'apiSearch');
        $this->get('api/vehicules/by-client', 'VehiculeController', 'apiByClient');
        $this->get('api/commandes/calendar', 'CommandeController', 'apiCalendar');
    }

    private function get(string $path, string $controller, string $method): void
    {
        $this->routes['GET'][$path] = ['controller' => $controller, 'method' => $method];
    }

    private function post(string $path, string $controller, string $method): void
    {
        $this->routes['POST'][$path] = ['controller' => $controller, 'method' => $method];
    }

    public function dispatch(): void
    {
        $httpMethod = $_SERVER['REQUEST_METHOD'];
        $url = $this->parseUrl();

        if (isset($this->routes[$httpMethod][$url])) {
            $route = $this->routes[$httpMethod][$url];
            $controller = new $route['controller']();
            $method = $route['method'];
            $controller->$method();
        } else {
            $this->notFound();
        }
    }

    private function parseUrl(): string
    {
        $url = $_GET['url'] ?? '';
        $url = rtrim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        return $url;
    }

    private function notFound(): void
    {
        http_response_code(404);
        require_once VIEW_PATH . 'layouts/404.php';
    }
}
