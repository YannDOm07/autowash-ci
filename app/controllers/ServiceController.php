<?php
class ServiceController extends Controller
{
    private Service $serviceModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireAdmin();
        $this->serviceModel = new Service();
    }

    public function index(): void
    {
        $services = $this->serviceModel->getAll();
        $this->view('services/index', compact('services'), 'admin');
    }

    public function create(): void
    {
        $categories = $this->serviceModel->getCategories();
        $this->view('services/create', compact('categories'), 'admin');
    }

    public function store(): void
    {
        $data = [
            'nom' => $this->sanitize($this->post('nom')),
            'description' => $this->sanitize($this->post('description')),
            'prix' => (int) $this->post('prix'),
            'duree_minutes' => (int) $this->post('duree_minutes'),
            'categorie' => $this->sanitize($this->post('categorie')),
        ];
        if (empty($data['nom']) || $data['prix'] <= 0) {
            $this->flash('error', 'Nom et prix requis.');
            $this->redirect('services/create');
            return;
        }
        $this->serviceModel->create($data);
        $this->flash('success', 'Service créé !');
        $this->redirect('services');
    }

    public function edit(): void
    {
        $id = (int) $this->get('id');
        $service = $this->serviceModel->getById($id);
        $categories = $this->serviceModel->getCategories();
        $this->view('services/edit', compact('service', 'categories'), 'admin');
    }

    public function update(): void
    {
        $id = (int) $this->post('id');
        $data = [
            'nom' => $this->sanitize($this->post('nom')),
            'description' => $this->sanitize($this->post('description')),
            'prix' => (int) $this->post('prix'),
            'duree_minutes' => (int) $this->post('duree_minutes'),
            'categorie' => $this->sanitize($this->post('categorie')),
            'actif' => (int) $this->post('actif'),
        ];
        $this->serviceModel->update($id, $data);
        $this->flash('success', 'Service modifié.');
        $this->redirect('services');
    }

    public function delete(): void
    {
        $id = (int) $this->post('id');
        $this->serviceModel->delete($id);
        $this->flash('success', 'Service supprimé.');
        $this->redirect('services');
    }
}

