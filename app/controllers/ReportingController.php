<?php
class ReportingController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireAdmin();
    }

    public function index(): void
    {
        $paiementModel = new Paiement();
        $fideliteModel = new Fidelite();
        $commandeModel = new Commande();

        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $monthStart = date('Y-m-01');
        $yearStart = date('Y-01-01');

        $statsJour = $paiementModel->getStatsPeriode($today, $today);
        $statsSemaine = $paiementModel->getStatsPeriode($weekStart, $today);
        $statsMois = $paiementModel->getStatsPeriode($monthStart, $today);
        $statsAnnee = $paiementModel->getStatsPeriode($yearStart, $today);
        $topClients = $fideliteModel->getTopClients(10);

        // Top 5 services
        $topServices = $this->db->query(
            "SELECT s.nom, s.categorie, COUNT(cs.id) as nb_ventes, SUM(cs.prix_unitaire) as ca
             FROM commande_services cs
             JOIN services s ON cs.service_id = s.id
             JOIN commandes co ON cs.commande_id = co.id
             WHERE co.statut = 'paye'
             GROUP BY s.id ORDER BY nb_ventes DESC LIMIT 5"
        );

        // CA par jour (30 derniers jours) pour graphique
        $caParJour = $this->db->query(
            "SELECT DATE(p.created_at) as date_calc, SUM(p.montant) as ca
             FROM paiements p WHERE p.statut='confirme' AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             GROUP BY DATE(p.created_at) ORDER BY date_calc ASC"
        );

        // Taux occupation RDV
        $totalRdv = $this->db->queryOne(
            "SELECT COUNT(*) as t FROM rendez_vous WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        )['t'] ?? 0;
        $rdvCompletes = $this->db->queryOne(
            "SELECT COUNT(*) as t FROM rendez_vous WHERE statut='complete' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        )['t'] ?? 0;

        $this->view('reporting/index', compact(
            'statsJour',
            'statsSemaine',
            'statsMois',
            'statsAnnee',
            'topClients',
            'topServices',
            'caParJour',
            'totalRdv',
            'rdvCompletes'
        ), 'admin');
    }

    public function apiStats(): void
    {
        $periode = $this->get('periode', 'mois');
        $paiementModel = new Paiement();
        [$debut, $fin] = match ($periode) {
            'jour' => [date('Y-m-d'), date('Y-m-d')],
            'semaine' => [date('Y-m-d', strtotime('monday this week')), date('Y-m-d')],
            'annee' => [date('Y-01-01'), date('Y-m-d')],
            default => [date('Y-m-01'), date('Y-m-d')],
        };
        $stats = $paiementModel->getStatsPeriode($debut, $fin);
        $this->json($stats);
    }
}

