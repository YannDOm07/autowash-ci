<?php
/**
 * DashboardController - AutoWash CI
 */
class DashboardController extends Controller
{

    public function __construct()
    {
        parent::__construct();
        Auth::requireCaissier();
    }

    public function index(): void
    {
        $commandeModel = new Commande();
        $clientModel = new Client();
        $serviceModel = new Service();
        $paiementModel = new Paiement();
        $fideliteModel = new Fidelite();

        $today = date('Y-m-d');

        // Stats du jour
        $statsJour = $commandeModel->getStatsDuJour($today);
        $statsPaiements = $paiementModel->getStatsPeriode($today, $today);

        // Commandes récentes
        $commandesRecentes = $commandeModel->getAll(['limit' => 8]);

        // Rendez-vous du jour
        $planningJour = $commandeModel->getPlanning($today);

        // Caisse ouverte ?
        $user = Auth::getUser();
        $caisseOuverte = $paiementModel->getSessionCaisseOuverte($user['id']);

        // Top clients
        $topClients = $fideliteModel->getTopClients(5);

        $layout = 'admin';

        $this->view('dashboard/index', compact(
            'statsJour',
            'statsPaiements',
            'commandesRecentes',
            'planningJour',
            'caisseOuverte',
            'topClients',
            'today'
        ), $layout);
    }
}

