<?php
class FideliteController extends Controller
{
    private Fidelite $fideliteModel;
    private Client $clientModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireCaissier();
        $this->fideliteModel = new Fidelite();
        $this->clientModel = new Client();
    }

    public function index(): void
    {
        $topClients = $this->fideliteModel->getTopClients(20);
        $layout = 'admin';
        $this->view('fidelite/index', compact('topClients'), $layout);
    }

    public function client(): void
    {
        $id = (int) $this->get('id');
        $client = $this->clientModel->getWithVehicules($id);
        if (!$client) {
            $this->redirect('fidelite');
            return;
        }
        $historique = $this->fideliteModel->getHistorique($id);
        $niveauInfo = $this->fideliteModel->getNiveauInfo($client['niveau_fidelite']);
        $ptsNext = $this->fideliteModel->getPointsForNextLevel($client['points'], $client['niveau_fidelite']);
        $layout = 'admin';
        $flash = $this->getFlash();
        $this->view('fidelite/client', compact('client', 'historique', 'niveauInfo', 'ptsNext', 'flash'), $layout);
    }

    public function echanger(): void
    {
        $clientId = (int) $this->post('client_id');
        $points = (int) $this->post('points');
        $description = $this->sanitize($this->post('description'));

        if ($this->fideliteModel->echangerPoints($clientId, $points, $description)) {
            $this->flash('success', $points . ' points échangés avec succès !');
        } else {
            $this->flash('error', 'Points insuffisants ou client introuvable.');
        }
        $this->redirect('fidelite/client?id=' . $clientId);
    }
}

