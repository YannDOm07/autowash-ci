<?php
class PaiementController extends Controller
{
    private Paiement $paiementModel;
    private Commande $commandeModel;
    private Fidelite $fideliteModel;
    private Client $clientModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireCaissier();
        $this->paiementModel = new Paiement();
        $this->commandeModel = new Commande();
        $this->fideliteModel = new Fidelite();
        $this->clientModel = new Client();
    }

    public function index(): void
    {
        $user = Auth::getUser();
        $caisseOuverte = $this->paiementModel->getSessionCaisseOuverte($user['id']);
        $layout = 'admin';
        $this->view('paiements/index', compact('caisseOuverte'), $layout);
    }

    public function create(): void
    {
        $commandeId = (int) $this->get('commande_id');
        $commande = $this->commandeModel->getById($commandeId);

        if (!$commande) {
            $this->flash('error', 'Commande introuvable.');
            $this->redirect('commandes');
            return;
        }

        $layout = 'admin';
        $flash = $this->getFlash();
        $this->view('paiements/create', compact('commande', 'flash'), $layout);
    }

    public function store(): void
    {
        $user = Auth::getUser();
        $commandeId = (int) $this->post('commande_id');
        $mode = $this->post('mode_paiement', 'especes');
        $montant = (float) $this->post('montant');
        $numMobile = $this->sanitize($this->post('numero_mobile'));

        $commande = $this->commandeModel->getById($commandeId);
        if (!$commande) {
            $this->flash('error', 'Commande introuvable.');
            $this->redirect('commandes');
            return;
        }

        if ($mode === 'especes') {
            // Paiement espèces immédiat
            $paiementId = $this->paiementModel->create([
                'commande_id' => $commandeId,
                'montant' => $montant,
                'mode_paiement' => 'especes',
                'statut' => 'confirme',
                'caissier_id' => $user['id'],
            ]);
            $this->finalizePaiement($commandeId, $commande, $montant);
            $this->flash('success', 'Paiement espèces confirmé !');
            $this->redirect('commandes/ticket?id=' . $commandeId);
        } else {
            // Mobile Money - simulation USSD
            $simulation = $this->paiementModel->simulerMobileMoney($mode, $numMobile, $montant);
            $paiementId = $this->paiementModel->create([
                'commande_id' => $commandeId,
                'montant' => $montant,
                'mode_paiement' => $mode,
                'statut' => 'en_attente',
                'reference_mobile' => $simulation['reference'],
                'numero_mobile' => $numMobile,
                'caissier_id' => $user['id'],
            ]);
            $_SESSION['pending_paiement'] = [
                'id' => $paiementId,
                'commande_id' => $commandeId,
                'reference' => $simulation['reference'],
                'message' => $simulation['message'],
                'ussd' => $simulation['ussd_instruction'],
                'montant' => $montant,
                'mode' => $mode,
            ];
            $this->redirect('paiements/confirmer?id=' . $paiementId);
        }
    }

    public function mobileMoney(): void
    {
        $commandeId = (int) $this->post('commande_id');
        $commande = $this->commandeModel->getById($commandeId);
        $layout = 'admin';
        $this->view('paiements/mobile_money', compact('commande'), $layout);
    }

    public function confirmer(): void
    {
        $paiementId = (int) $this->get('id');
        $pending = $_SESSION['pending_paiement'] ?? null;
        $layout = 'admin';

        if ($this->isPost()) {
            // Confirmation du paiement Mobile Money
            if ($pending && (int) $pending['id'] === $paiementId) {
                $this->paiementModel->confirmer($paiementId, $pending['reference']);
                $commande = $this->commandeModel->getById($pending['commande_id']);
                $this->finalizePaiement($pending['commande_id'], $commande, $pending['montant']);
                unset($_SESSION['pending_paiement']);
                $this->flash('success', 'Paiement Mobile Money confirmé ! Réf: ' . $pending['reference']);
                $this->redirect('commandes/ticket?id=' . $pending['commande_id']);
            } else {
                $this->flash('error', 'Session de paiement expirée.');
                $this->redirect('commandes');
            }
        } else {
            $this->view('paiements/confirmer', compact('pending', 'paiementId'), $layout);
        }
    }

    private function finalizePaiement(int $commandeId, array $commande, float $montant): void
    {
        // Marquer la commande comme payée
        $this->commandeModel->updateStatut($commandeId, 'paye');

        // Calculer et ajouter les points fidélité
        $points = $this->fideliteModel->enregistrerGain($commande['client_id'], $commandeId, (int) $montant);
        $this->commandeModel->updateTotal($commandeId, (int) $montant, $points);

        // Mettre à jour la session caisse
        $user = Auth::getUser();
        $caisseSession = $this->paiementModel->getSessionCaisseOuverte($user['id']);
        if ($caisseSession) {
            $mode = $this->post('mode_paiement', 'especes');
            $this->paiementModel->updateCaisseOnPaiement($caisseSession['id'], $montant, $mode);
        }
    }

    public function ouvrirCaisse(): void
    {
        $user = Auth::getUser();
        $caisseOuverte = $this->paiementModel->getSessionCaisseOuverte($user['id']);
        $layout = 'admin';
        $flash = $this->getFlash();
        $this->view('paiements/ouvrir_caisse', compact('caisseOuverte', 'flash'), $layout);
    }

    public function ouvrirCaissePost(): void
    {
        $user = Auth::getUser();
        $fond = (float) $this->post('fond_ouverture', 0);
        $caisseExistante = $this->paiementModel->getSessionCaisseOuverte($user['id']);
        if ($caisseExistante) {
            $this->flash('error', 'Une session de caisse est déjà ouverte.');
        } else {
            $this->paiementModel->ouvrirCaisse($user['id'], $fond);
            $this->flash('success', 'Caisse ouverte avec un fond de ' . number_format($fond, 0, ',', ' ') . ' FCFA.');
        }
        $this->redirect('dashboard');
    }

    public function fermerCaisse(): void
    {
        $user = Auth::getUser();
        $sessionId = (int) $this->post('session_id');
        $this->paiementModel->fermerCaisse($sessionId);
        $this->flash('success', 'Caisse fermée avec succès.');
        $this->redirect('dashboard');
    }
}

