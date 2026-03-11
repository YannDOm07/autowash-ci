<?php
class CommandeController extends Controller
{
    private Commande $commandeModel;
    private Client $clientModel;
    private Service $serviceModel;
    private Vehicule $vehiculeModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireCaissier();
        $this->commandeModel = new Commande();
        $this->clientModel = new Client();
        $this->serviceModel = new Service();
        $this->vehiculeModel = new Vehicule();
    }

    public function index(): void
    {
        $filters = [
            'statut' => $this->get('statut', ''),
            'date' => $this->get('date', ''),
        ];
        $commandes = $this->commandeModel->getAll($filters);
        $layout = 'admin';
        $this->view('commandes/index', compact('commandes', 'filters'), $layout);
    }

    public function create(): void
    {
        $clientId = (int) $this->get('client_id');
        $client = $clientId ? $this->clientModel->getById($clientId) : null;
        $vehicules = $clientId ? $this->vehiculeModel->getByClientId($clientId) : [];
        $services = $this->serviceModel->getAllGroupedByCategorie();
        $clients = $this->clientModel->getAll(50);
        $layout = 'admin';
        $flash = $this->getFlash();
        $this->view('commandes/create', compact('client', 'vehicules', 'services', 'clients', 'clientId', 'flash'), $layout);
    }

    public function store(): void
    {
        $user = Auth::getUser();
        $clientId = (int) $this->post('client_id');
        $vehiculeId = (int) $this->post('vehicule_id');
        $serviceIds = $_POST['services'] ?? [];
        $typeCmd = $this->post('type_commande', 'urgent');
        $dateRdv = $this->post('date_rdv');
        $notes = $this->sanitize($this->post('notes'));

        if (!$clientId || !$vehiculeId || empty($serviceIds)) {
            $this->flash('error', 'Client, véhicule et au moins un service sont requis.');
            $this->redirect('commandes/create?client_id=' . $clientId);
            return;
        }

        // Calculer le total
        $total = 0;
        $prix = [];
        foreach ($serviceIds as $sid) {
            $service = $this->serviceModel->getById((int) $sid);
            if ($service) {
                $prix[] = $service['prix'];
                $total += $service['prix'];
            }
        }

        $this->db->beginTransaction();
        try {
            $commandeId = $this->commandeModel->create([
                'client_id' => $clientId,
                'vehicule_id' => $vehiculeId,
                'user_id' => $user['id'],
                'type_commande' => $typeCmd,
                'date_rdv' => $dateRdv ?: null,
                'notes' => $notes,
                'total' => $total,
                'statut' => 'en_attente',
            ]);
            $this->commandeModel->addServices($commandeId, $serviceIds, $prix);
            $this->db->commit();
            $this->flash('success', 'Commande #' . $commandeId . ' créée ! Total : ' . number_format($total, 0, ',', ' ') . ' FCFA');
            $this->redirect('paiements/create?commande_id=' . $commandeId);
        } catch (Exception $e) {
            $this->db->rollback();
            $this->flash('error', 'Erreur lors de la création : ' . $e->getMessage());
            $this->redirect('commandes/create?client_id=' . $clientId);
        }
    }

    public function show(): void
    {
        $id = (int) $this->get('id');
        $commande = $this->commandeModel->getById($id);
        if (!$commande) {
            $this->redirect('commandes');
            return;
        }
        $fideliteModel = new Fidelite();
        $niveauInfo = $fideliteModel->getNiveauInfo($commande['niveau_fidelite'] ?? 'bronze');
        $layout = 'admin';
        $flash = $this->getFlash();
        $this->view('commandes/show', compact('commande', 'niveauInfo', 'flash'), $layout);
    }

    public function updateStatut(): void
    {
        $id = (int) $this->post('id');
        $statut = $this->post('statut');
        $this->commandeModel->updateStatut($id, $statut);
        $this->flash('success', 'Statut mis à jour.');
        $this->redirect('commandes/show?id=' . $id);
    }

    public function ticket(): void
    {
        $id = (int) $this->get('id');
        $commande = $this->commandeModel->getById($id);
        $this->view('commandes/ticket', compact('commande'), 'public');
    }

    public function planning(): void
    {
        $date = $this->get('date', date('Y-m-d'));
        $items = $this->commandeModel->getPlanning($date);
        $rdvs = $this->commandeModel->getRdvFuturs();
        $layout = 'admin';
        $this->view('commandes/planning', compact('items', 'date', 'rdvs'), $layout);
    }

    public function rendezVous(): void
    {
        $rdvs = $this->commandeModel->getRdvFuturs();
        $clients = $this->clientModel->getAll(100);
        $layout = 'admin';
        $flash = $this->getFlash();
        $this->view('commandes/rendez_vous', compact('rdvs', 'clients', 'flash'), $layout);
    }

    public function storeRdv(): void
    {
        $data = [
            'client_id' => (int) $this->post('client_id'),
            'vehicule_id' => (int) $this->post('vehicule_id') ?: null,
            'date_rdv' => $this->post('date_rdv'),
            'notes' => $this->sanitize($this->post('notes')),
            'source' => 'caissier',
        ];
        if (!$data['client_id'] || !$data['date_rdv']) {
            $this->flash('error', 'Client et date de RDV requis.');
            $this->redirect('rendez-vous');
            return;
        }
        $this->commandeModel->createRdv($data);
        $this->flash('success', 'Rendez-vous confirmé !');
        $this->redirect('rendez-vous');
    }

    // API - événements calendrier
    public function apiCalendar(): void
    {
        $month = $this->get('month', date('Y-m'));
        $events = $this->commandeModel->getCalendarEvents($month);
        $result = array_map(fn($e) => [
            'id' => $e['id'],
            'title' => $e['client_nom'] . ' - ' . $e['marque'],
            'start' => $e['date_rdv'],
            'color' => match ($e['statut']) {
                'paye' => '#22c55e',
                'annule' => '#ef4444',
                'en_cours' => '#f59e0b',
                default => '#3b82f6',
            }
        ], $events);
        $this->json($result);
    }
}

