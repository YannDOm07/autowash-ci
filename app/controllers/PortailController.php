<?php
/**
 * PortailController - AutoWash CI
 * Partie publique pour les clients
 */
class PortailController extends Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    // ============================
    // Page d'accueil du portail
    // ============================
    public function index(): void
    {
        $serviceModel = new Service();
        $services = $serviceModel->getAllGroupedByCategorie();

        $this->view('portail/index', [
            'services' => $services,
            'flash' => $this->getFlash()
        ], 'public');
    }

    // ============================
    // Catalogue complet des prix
    // ============================
    public function catalogue(): void
    {
        $serviceModel = new Service();
        $services = $serviceModel->getAllGroupedByCategorie();

        $this->view('portail/catalogue', [
            'services' => $services,
            'flash' => $this->getFlash()
        ], 'public');
    }

    // ============================
    // Suivi de l'état du véhicule (ancien)
    // ============================
    public function suivi(): void
    {
        // On redirige l'ancien formulaire vers le nouvel espace client
        $this->monEspace();
    }

    // ============================
    // Mon Espace Client (solde, historique, véhicules)
    // ============================
    public function monEspace(): void
    {
        // Le client peut accéder via GET (session) ou POST (formulaire téléphone)
        $tel = $_POST['telephone'] ?? ($_SESSION['client_tel'] ?? null);

        if (!$tel) {
            $this->flash('error', 'Veuillez renseigner votre numéro de téléphone.');
            $this->redirect('portail');
            return;
        }

        $tel = preg_replace('/[^0-9\+]/', '', $tel);

        $clientModel = new Client();
        $db = Database::getInstance();
        $client = $db->queryOne("SELECT * FROM clients WHERE REPLACE(telephone, ' ', '') LIKE ?", ["%$tel%"]);

        if (!$client) {
            // Nouveau client : stocker le numéro et rediriger vers l'inscription
            $_SESSION['inscription_tel'] = $tel;
            $this->redirect('portail/inscription');
            return;
        }

        // Sauvegarder le téléphone en session pour la navigation
        $_SESSION['client_tel'] = $client['telephone'];
        $_SESSION['client_id'] = $client['id'];

        // Charger les données complètes
        $vehiculeModel = new Vehicule();
        $vehicules = $vehiculeModel->getByClientId($client['id']);

        $fideliteModel = new Fidelite();
        $historique = $fideliteModel->getHistorique($client['id'], 15);
        $niveauInfo = $fideliteModel->getNiveauInfo($client['niveau_fidelite']);
        $ptsNext = $fideliteModel->getPointsForNextLevel($client['points'], $client['niveau_fidelite']);

        // Dernières commandes
        $commandes = $db->query(
            "SELECT co.*, v.marque, v.immatriculation, v.couleur,
             GROUP_CONCAT(s.nom SEPARATOR ', ') as services_noms
             FROM commandes co
             LEFT JOIN vehicules v ON co.vehicule_id = v.id
             LEFT JOIN commande_services cs ON co.id = cs.commande_id
             LEFT JOIN services s ON cs.service_id = s.id
             WHERE co.client_id = ? GROUP BY co.id ORDER BY co.created_at DESC LIMIT 10",
            [$client['id']]
        );

        // Rendez-vous à venir
        $rdvs = $db->query(
            "SELECT r.*, v.marque, v.immatriculation
             FROM rendez_vous r
             LEFT JOIN vehicules v ON r.vehicule_id = v.id
             WHERE r.client_id = ? AND r.statut = 'confirme' AND r.date_rdv >= NOW()
             ORDER BY r.date_rdv ASC",
            [$client['id']]
        );

        $this->view('portail/mon-espace', [
            'client' => $client,
            'vehicules' => $vehicules,
            'historique' => $historique,
            'commandes' => $commandes,
            'rdvs' => $rdvs,
            'niveauInfo' => $niveauInfo,
            'ptsNext' => $ptsNext,
            'flash' => $this->getFlash()
        ], 'public');
    }

    // ============================
    // Formulaire de prise de rendez-vous
    // ============================
    public function rdv(): void
    {
        // Le client doit être identifié
        $clientId = $_SESSION['client_id'] ?? null;
        $tel = $_SESSION['client_tel'] ?? null;

        if (!$clientId) {
            $this->flash('error', 'Veuillez d\'abord accéder à votre espace client.');
            $this->redirect('portail');
            return;
        }

        $clientModel = new Client();
        $client = $clientModel->getById($clientId);

        if (!$client) {
            unset($_SESSION['client_id'], $_SESSION['client_tel']);
            $this->flash('error', 'Client introuvable.');
            $this->redirect('portail');
            return;
        }

        $vehiculeModel = new Vehicule();
        $vehicules = $vehiculeModel->getByClientId($clientId);

        $serviceModel = new Service();
        $services = $serviceModel->getAll(true);

        $this->view('portail/rdv', [
            'client' => $client,
            'vehicules' => $vehicules,
            'services' => $services,
            'flash' => $this->getFlash()
        ], 'public');
    }

    // ============================
    // Enregistrer un rendez-vous
    // ============================
    public function storeRdv(): void
    {
        $clientId = $_SESSION['client_id'] ?? null;

        if (!$clientId) {
            $this->flash('error', 'Veuillez d\'abord accéder à votre espace client.');
            $this->redirect('portail');
            return;
        }

        $vehiculeId = $this->post('vehicule_id');
        $dateRdv = $this->post('date_rdv');
        $heureRdv = $this->post('heure_rdv');
        $servicesNotes = $this->post('services_notes');

        if (empty($dateRdv) || empty($heureRdv)) {
            $this->flash('error', 'Veuillez renseigner la date et l\'heure du rendez-vous.');
            $this->redirect('portail/rdv');
            return;
        }

        $dateComplete = $dateRdv . ' ' . $heureRdv . ':00';

        // Vérifier que la date est dans le futur
        if (strtotime($dateComplete) <= time()) {
            $this->flash('error', 'La date du rendez-vous doit être dans le futur.');
            $this->redirect('portail/rdv');
            return;
        }

        $db = Database::getInstance();
        $db->execute(
            "INSERT INTO rendez_vous (client_id, vehicule_id, date_rdv, services_notes, statut, source)
             VALUES (?, ?, ?, ?, 'confirme', 'en_ligne')",
            [$clientId, $vehiculeId ?: null, $dateComplete, $servicesNotes]
        );

        $rdvId = $db->lastInsertId();

        // Si paiement mobile money
        $modePaiement = $this->post('mode_paiement');
        $numMobile = $this->post('numero_mobile');

        if ($modePaiement && in_array($modePaiement, ['orange_money', 'moov_money']) && $numMobile) {
            // Stocker les infos de paiement en session pour confirmation
            $_SESSION['rdv_paiement'] = [
                'rdv_id' => $rdvId,
                'mode' => $modePaiement,
                'numero' => $numMobile,
                'montant' => $this->post('montant_estime', 0)
            ];
            $this->flash('success', '✅ Rendez-vous #' . $rdvId . ' confirmé avec paiement ' .
                ($modePaiement === 'orange_money' ? 'Orange Money' : 'Moov Money') .
                ' ! Vous recevrez une confirmation par SMS.');
        } else {
            $this->flash('success', '✅ Rendez-vous #' . $rdvId . ' confirmé avec succès ! Paiement à effectuer sur place.');
        }

        $this->redirect('portail/mon-espace');
    }

    // ============================
    // Paiement Mobile Money pour RDV
    // ============================
    public function payerRdv(): void
    {
        $clientId = $_SESSION['client_id'] ?? null;

        if (!$clientId) {
            $this->flash('error', 'Veuillez d\'abord accéder à votre espace client.');
            $this->redirect('portail');
            return;
        }

        $rdvId = (int) $this->post('rdv_id');
        $modePaiement = $this->post('mode_paiement');
        $numMobile = $this->post('numero_mobile');

        if (!$rdvId || !$modePaiement || !$numMobile) {
            $this->flash('error', 'Veuillez remplir tous les champs de paiement.');
            $this->redirect('portail/mon-espace');
            return;
        }

        $db = Database::getInstance();
        // Vérifier que le RDV appartient au client
        $rdv = $db->queryOne("SELECT * FROM rendez_vous WHERE id = ? AND client_id = ?", [$rdvId, $clientId]);

        if (!$rdv) {
            $this->flash('error', 'Rendez-vous introuvable.');
            $this->redirect('portail/mon-espace');
            return;
        }

        // Simulation du paiement Mobile Money (dans un vrai projet, intégration API)
        $reference = strtoupper(substr($modePaiement === 'orange_money' ? 'OM' : 'MM', 0, 2))
            . '-RDV-' . date('Ymd') . '-' . str_pad($rdvId, 4, '0', STR_PAD_LEFT);

        // Marquer le RDV comme confirmé (il l'est déjà, mais on pourrait avoir un statut "payé")
        $db->execute("UPDATE rendez_vous SET statut = 'confirme' WHERE id = ?", [$rdvId]);

        $operateur = $modePaiement === 'orange_money' ? 'Orange Money' : 'Moov Money';
        $this->flash('success', '✅ Paiement ' . $operateur . ' confirmé ! Référence : ' . $reference . '. Votre rendez-vous est validé.');
        $this->redirect('portail/mon-espace');
    }

    // ============================
    // Ajouter un véhicule (POST depuis l'espace client)
    // ============================
    public function storeVehicule(): void
    {
        $clientId = $_SESSION['client_id'] ?? null;

        if (!$clientId) {
            $this->flash('error', 'Veuillez d\'abord accéder à votre espace client.');
            $this->redirect('portail');
            return;
        }

        $marque       = trim($this->post('marque'));
        $modele       = trim($this->post('modele'));
        $immat        = strtoupper(trim($this->post('immatriculation')));
        $couleur      = trim($this->post('couleur'));
        $typeVehicule = $this->post('type_vehicule') ?: 'berline';

        if (empty($marque)) {
            $this->flash('error', 'La marque du véhicule est obligatoire.');
            $this->redirect('portail/mon-espace');
            return;
        }

        $vehiculeModel = new Vehicule();
        $vehiculeModel->create([
            'client_id'      => $clientId,
            'marque'         => $marque,
            'modele'         => $modele ?: null,
            'immatriculation'=> $immat ?: null,
            'couleur'        => $couleur ?: null,
            'type_vehicule'  => $typeVehicule
        ]);

        $this->flash('success', '🚗 Véhicule ajouté avec succès à votre espace !');
        $this->redirect('portail/mon-espace');
    }

    // ============================
    // Inscription nouveau client (GET)
    // ============================
    public function inscription(): void
    {
        // Si déjà connecté, aller directement à l'espace
        if (!empty($_SESSION['client_id'])) {
            $this->redirect('portail/mon-espace');
            return;
        }

        $tel = $_SESSION['inscription_tel'] ?? '';

        $this->view('portail/inscription', [
            'telephone'  => $tel,
            'flash'      => $this->getFlash()
        ], 'public');
    }

    // ============================
    // Enregistrer un nouveau client (POST)
    // ============================
    public function storeInscription(): void
    {
        $nom       = trim($this->post('nom'));
        $prenom    = trim($this->post('prenom'));
        $telephone = preg_replace('/[^0-9\+]/', '', $this->post('telephone'));

        // Validation
        if (empty($nom) || empty($telephone)) {
            $this->flash('error', 'Le nom et le numéro de téléphone sont obligatoires.');
            $this->redirect('portail/inscription');
            return;
        }

        // Vérifier que le numéro n'existe pas déjà
        $db     = Database::getInstance();
        $exists = $db->queryOne(
            "SELECT id FROM clients WHERE REPLACE(telephone, ' ', '') LIKE ?",
            ["%$telephone%"]
        );

        if ($exists) {
            // Le client existe déjà : connexion directe
            $_SESSION['client_id']  = $exists['id'];
            $client = $db->queryOne("SELECT * FROM clients WHERE id = ?", [$exists['id']]);
            $_SESSION['client_tel'] = $client['telephone'];
            unset($_SESSION['inscription_tel']);
            $this->flash('success', '✅ Ce numéro est déjà enregistré. Bienvenue dans votre espace !');
            $this->redirect('portail/mon-espace');
            return;
        }

        // Créer le nouveau client
        $clientModel = new Client();
        $clientId = $clientModel->create([
            'nom'       => $nom,
            'prenom'    => $prenom,
            'telephone' => $telephone,
            'email'     => null
        ]);

        // Ouvrir la session
        $_SESSION['client_id']  = $clientId;
        $_SESSION['client_tel'] = $telephone;
        unset($_SESSION['inscription_tel']);

        $this->flash('success', '🎉 Bienvenue ' . htmlspecialchars($prenom ?: $nom) . ' ! Votre espace fidélité AutoWash CI est maintenant actif.');
        $this->redirect('portail/mon-espace');
    }

    // ============================
    // Déconnexion client
    // ============================
    public function deconnexion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Supprimer les variables de session spécifiques au portail
        unset($_SESSION['client_id'], $_SESSION['client_tel']);

        // Détruire complètement la session pour être sûr qu'aucun compte n'est connecté
        session_destroy();

        // On ne peut pas utiliser checkAuth ou getFlash si session_destroy() a été appelée juste avant.
        // On redirige alors simplement vers login sans message flash pour éviter des erreurs
        header("Location: " . BASE_URL . "login");
        exit;
    }
}

