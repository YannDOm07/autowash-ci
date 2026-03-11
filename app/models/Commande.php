<?php
/**
 * Modèle Commande - AutoWash CI
 */
class Commande
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(array $filters = []): array
    {
        $sql = "SELECT co.*, 
                cl.nom as client_nom, cl.prenom as client_prenom, cl.telephone as client_tel, cl.niveau_fidelite,
                v.marque, v.modele, v.immatriculation, v.couleur,
                u.nom as caissier_nom,
                GROUP_CONCAT(s.nom SEPARATOR ' + ') as services_noms
                FROM commandes co
                JOIN clients cl ON co.client_id = cl.id
                JOIN vehicules v ON co.vehicule_id = v.id
                JOIN users u ON co.user_id = u.id
                LEFT JOIN commande_services cs ON co.id = cs.commande_id
                LEFT JOIN services s ON cs.service_id = s.id";

        $conditions = [];
        $params = [];

        if (!empty($filters['statut'])) {
            $conditions[] = "co.statut = ?";
            $params[] = $filters['statut'];
        }
        if (!empty($filters['date'])) {
            $conditions[] = "DATE(co.created_at) = ?";
            $params[] = $filters['date'];
        }
        if (!empty($filters['client_id'])) {
            $conditions[] = "co.client_id = ?";
            $params[] = $filters['client_id'];
        }

        if ($conditions) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        $sql .= " GROUP BY co.id ORDER BY co.created_at DESC";

        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int) $filters['limit'];
        }

        return $this->db->query($sql, $params);
    }

    public function getById(int $id): ?array
    {
        $commande = $this->db->queryOne(
            "SELECT co.*, 
             cl.nom as client_nom, cl.prenom as client_prenom, cl.telephone as client_tel, cl.points, cl.niveau_fidelite,
             v.marque, v.modele, v.immatriculation, v.couleur, v.type_vehicule,
             u.nom as caissier_nom
             FROM commandes co
             JOIN clients cl ON co.client_id = cl.id
             JOIN vehicules v ON co.vehicule_id = v.id
             JOIN users u ON co.user_id = u.id
             WHERE co.id = ?",
            [$id]
        );
        if (!$commande)
            return null;
        $commande['services'] = $this->db->query(
            "SELECT cs.*, s.nom, s.categorie FROM commande_services cs 
             JOIN services s ON cs.service_id = s.id WHERE cs.commande_id = ?",
            [$id]
        );
        $commande['paiement'] = $this->db->queryOne(
            "SELECT * FROM paiements WHERE commande_id = ? ORDER BY id DESC LIMIT 1",
            [$id]
        );
        return $commande;
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO commandes (client_id, vehicule_id, user_id, statut, type_commande, date_rdv, notes, total)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['client_id'],
                $data['vehicule_id'],
                $data['user_id'],
                $data['statut'] ?? 'en_attente',
                $data['type_commande'] ?? 'urgent',
                $data['date_rdv'] ?? null,
                $data['notes'] ?? null,
                $data['total'] ?? 0
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function addServices(int $commandeId, array $serviceIds, array $prix): void
    {
        foreach ($serviceIds as $i => $serviceId) {
            $this->db->execute(
                "INSERT INTO commande_services (commande_id, service_id, prix_unitaire) VALUES (?, ?, ?)",
                [$commandeId, $serviceId, $prix[$i] ?? 0]
            );
        }
    }

    public function updateStatut(int $id, string $statut): bool
    {
        return $this->db->execute("UPDATE commandes SET statut=? WHERE id=?", [$statut, $id]) > 0;
    }

    public function updateTotal(int $id, int $total, int $points): void
    {
        $this->db->execute("UPDATE commandes SET total=?, points_gagnes=? WHERE id=?", [$total, $points, $id]);
    }

    public function getPlanning(string $date): array
    {
        return $this->db->query(
            "SELECT co.*, cl.nom as client_nom, cl.prenom as client_prenom, v.marque, v.modele, v.couleur,
             GROUP_CONCAT(s.nom) as services_noms
             FROM commandes co
             JOIN clients cl ON co.client_id = cl.id
             JOIN vehicules v ON co.vehicule_id = v.id
             LEFT JOIN commande_services cs ON co.id = cs.commande_id
             LEFT JOIN services s ON cs.service_id = s.id
             WHERE DATE(co.date_rdv) = ? OR (co.type_commande = 'urgent' AND DATE(co.created_at) = ?)
             GROUP BY co.id ORDER BY co.date_rdv ASC, co.created_at ASC",
            [$date, $date]
        );
    }

    public function getCalendarEvents(string $month): array
    {
        return $this->db->query(
            "SELECT co.id, cl.nom as client_nom, v.marque, co.date_rdv, co.statut
             FROM commandes co
             JOIN clients cl ON co.client_id = cl.id
             JOIN vehicules v ON co.vehicule_id = v.id
             WHERE DATE_FORMAT(co.date_rdv, '%Y-%m') = ? AND co.date_rdv IS NOT NULL
             ORDER BY co.date_rdv ASC",
            [$month]
        );
    }

    public function getStatsDuJour(string $date): array
    {
        return $this->db->queryOne(
            "SELECT COUNT(*) as total_commandes,
             SUM(CASE WHEN statut = 'paye' THEN total ELSE 0 END) as ca_jour,
             SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) as en_cours,
             SUM(CASE WHEN type_commande = 'urgent' THEN 1 ELSE 0 END) as urgents
             FROM commandes WHERE DATE(created_at) = ?",
            [$date]
        ) ?? [];
    }

    public function count(): int
    {
        return (int) ($this->db->queryOne("SELECT COUNT(*) as t FROM commandes")['t'] ?? 0);
    }

    public function createRdv(array $data): int
    {
        $this->db->execute(
            "INSERT INTO rendez_vous (client_id, vehicule_id, date_rdv, services_notes, statut, source)
             VALUES (?, ?, ?, ?, 'confirme', ?)",
            [$data['client_id'], $data['vehicule_id'] ?? null, $data['date_rdv'], $data['notes'] ?? null, $data['source'] ?? 'caissier']
        );
        return (int) $this->db->lastInsertId();
    }

    public function getRdvFuturs(): array
    {
        return $this->db->query(
            "SELECT r.*, cl.nom as client_nom, cl.prenom as client_prenom, cl.telephone,
             v.marque, v.modele FROM rendez_vous r
             JOIN clients cl ON r.client_id = cl.id
             LEFT JOIN vehicules v ON r.vehicule_id = v.id
             WHERE r.date_rdv >= NOW() AND r.statut = 'confirme' ORDER BY r.date_rdv ASC LIMIT 20"
        );
    }
}
