<?php
/**
 * ClientController - AutoWash CI
 */
class ClientController extends Controller
{

    private Client $clientModel;
    private Vehicule $vehiculeModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireCaissier();
        $this->clientModel = new Client();
        $this->vehiculeModel = new Vehicule();
    }

    public function index(): void
    {
        $search = $this->get('q', '');
        $clients = $search
            ? $this->clientModel->search($search)
            : $this->clientModel->getAll();
        $layout = 'admin';
        $this->view('clients/index', compact('clients', 'search', 'layout'), $layout);
    }

    public function create(): void
    {
        $layout = 'admin';
        $this->view('clients/create', ['flash' => $this->getFlash()], $layout);
    }

    public function store(): void
    {
        $data = [
            'nom' => $this->sanitize($this->post('nom')),
            'prenom' => $this->sanitize($this->post('prenom')),
            'telephone' => $this->sanitize($this->post('telephone')),
            'email' => $this->sanitize($this->post('email')),
        ];

        if (empty($data['nom']) || empty($data['telephone'])) {
            $this->flash('error', 'Nom et téléphone sont obligatoires.');
            $this->redirect('clients/create');
            return;
        }

        // Vérifier si le téléphone existe déjà
        if ($this->clientModel->getByTelephone($data['telephone'])) {
            $this->flash('error', 'Ce numéro de téléphone est déjà enregistré.');
            $this->redirect('clients/create');
            return;
        }

        $id = $this->clientModel->create($data);
        $this->flash('success', 'Client créé avec succès !');
        $this->redirect('clients/show?id=' . $id);
    }

    public function show(): void
    {
        $id = (int) $this->get('id');
        $client = $this->clientModel->getWithVehicules($id);
        if (!$client) {
            $this->flash('error', 'Client introuvable.');
            $this->redirect('clients');
            return;
        }
        $fideliteModel = new Fidelite();
        $niveauInfo = $fideliteModel->getNiveauInfo($client['niveau_fidelite']);
        $ptsNext = $fideliteModel->getPointsForNextLevel($client['points'], $client['niveau_fidelite']);
        $layout = 'admin';
        $this->view('clients/show', compact('client', 'niveauInfo', 'ptsNext'), $layout);
    }

    public function edit(): void
    {
        $id = (int) $this->get('id');
        $client = $this->clientModel->getById($id);
        if (!$client) {
            $this->redirect('clients');
            return;
        }
        $layout = 'admin';
        $this->view('clients/edit', ['client' => $client, 'flash' => $this->getFlash()], $layout);
    }

    public function update(): void
    {
        $id = (int) $this->post('id');
        $data = [
            'nom' => $this->sanitize($this->post('nom')),
            'prenom' => $this->sanitize($this->post('prenom')),
            'telephone' => $this->sanitize($this->post('telephone')),
            'email' => $this->sanitize($this->post('email')),
        ];
        $this->clientModel->update($id, $data);
        $this->flash('success', 'Client mis à jour.');
        $this->redirect('clients/show?id=' . $id);
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        $id = (int) $this->post('id');
        $this->clientModel->delete($id);
        $this->flash('success', 'Client supprimé.');
        $this->redirect('clients');
    }

    public function search(): void
    {
        $q = $this->get('q', '');
        $clients = $this->clientModel->search($q);
        $layout = 'admin';
        $this->view('clients/index', ['clients' => $clients, 'search' => $q], $layout);
    }

    // API AJAX - recherche rapide
    public function apiSearch(): void
    {
        $q = $this->get('q', '');
        $clients = $this->clientModel->search($q);
        $this->json(['clients' => $clients]);
    }
}

