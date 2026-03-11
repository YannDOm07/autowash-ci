<?php
class VehiculeController extends Controller
{
    private Vehicule $vehiculeModel;
    private Client $clientModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireCaissier();
        $this->vehiculeModel = new Vehicule();
        $this->clientModel = new Client();
    }

    public function index(): void
    {
        $vehicules = $this->vehiculeModel->getAll();
        $layout = 'admin';
        $this->view('vehicules/index', compact('vehicules'), $layout);
    }

    public function create(): void
    {
        $clientId = (int) $this->get('client_id');
        $client = $clientId ? $this->clientModel->getById($clientId) : null;
        $types = $this->vehiculeModel->getTypes();
        $layout = 'admin';
        $this->view('vehicules/create', compact('client', 'types', 'clientId'), $layout);
    }

    public function store(): void
    {
        $data = [
            'client_id' => (int) $this->post('client_id'),
            'marque' => $this->sanitize($this->post('marque')),
            'modele' => $this->sanitize($this->post('modele')),
            'immatriculation' => $this->sanitize($this->post('immatriculation')),
            'couleur' => $this->sanitize($this->post('couleur')),
            'type_vehicule' => $this->sanitize($this->post('type_vehicule')),
        ];

        if (empty($data['marque']) || empty($data['client_id'])) {
            $this->flash('error', 'Marque et client sont obligatoires.');
            $this->redirect('vehicules/create?client_id=' . $data['client_id']);
            return;
        }

        $id = $this->vehiculeModel->create($data);
        $this->flash('success', 'Véhicule ajouté !');
        $this->redirect('clients/show?id=' . $data['client_id']);
    }

    public function edit(): void
    {
        $id = (int) $this->get('id');
        $vehicule = $this->vehiculeModel->getById($id);
        $types = $this->vehiculeModel->getTypes();
        $layout = 'admin';
        $this->view('vehicules/edit', compact('vehicule', 'types'), $layout);
    }

    public function update(): void
    {
        $id = (int) $this->post('id');
        $data = [
            'marque' => $this->sanitize($this->post('marque')),
            'modele' => $this->sanitize($this->post('modele')),
            'immatriculation' => $this->sanitize($this->post('immatriculation')),
            'couleur' => $this->sanitize($this->post('couleur')),
            'type_vehicule' => $this->sanitize($this->post('type_vehicule')),
        ];
        $vehicule = $this->vehiculeModel->getById($id);
        $this->vehiculeModel->update($id, $data);
        $this->flash('success', 'Véhicule modifié.');
        $this->redirect('clients/show?id=' . $vehicule['client_id']);
    }

    public function delete(): void
    {
        $id = (int) $this->post('id');
        $vehicule = $this->vehiculeModel->getById($id);
        $clientId = $vehicule['client_id'] ?? null;
        $this->vehiculeModel->delete($id);
        $this->flash('success', 'Véhicule supprimé.');
        $this->redirect($clientId ? 'clients/show?id=' . $clientId : 'vehicules');
    }

    public function apiByClient(): void
    {
        $clientId = (int) $this->get('client_id');
        $vehicules = $this->vehiculeModel->getByClientId($clientId);
        $this->json(['vehicules' => $vehicules]);
    }
}

