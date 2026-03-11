<?php
/**
 * Modèle Client - AutoWash CI
 */
class Client
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(int $limit = 100, int $offset = 0): array
    {
        return $this->db->query(
            "SELECT c.*, 
             (SELECT COUNT(*) FROM vehicules WHERE client_id = c.id) as nb_vehicules,
             (SELECT COUNT(*) FROM commandes WHERE client_id = c.id AND statut = 'paye') as nb_commandes
             FROM clients c ORDER BY c.nom ASC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public function getById(int $id): ?array
    {
        return $this->db->queryOne("SELECT * FROM clients WHERE id = ?", [$id]);
    }

    public function getByTelephone(string $telephone): ?array
    {
        return $this->db->queryOne("SELECT * FROM clients WHERE telephone = ?", [$telephone]);
    }

    public function search(string $query): array
    {
        $q = '%' . $query . '%';
        return $this->db->query(
            "SELECT * FROM clients WHERE nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? ORDER BY nom ASC LIMIT 20",
            [$q, $q, $q]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO clients (nom, prenom, telephone, email) VALUES (?, ?, ?, ?)",
            [$data['nom'], $data['prenom'] ?? null, $data['telephone'], $data['email'] ?? null]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $affected = $this->db->execute(
            "UPDATE clients SET nom=?, prenom=?, telephone=?, email=? WHERE id=?",
            [$data['nom'], $data['prenom'] ?? null, $data['telephone'], $data['email'] ?? null, $id]
        );
        return $affected > 0;
    }

    public function delete(int $id): bool
    {
        return $this->db->execute("DELETE FROM clients WHERE id = ?", [$id]) > 0;
    }

    public function addPoints(int $clientId, int $points): void
    {
        $this->db->execute(
            "UPDATE clients SET points = points + ? WHERE id = ?",
            [$points, $clientId]
        );
        $this->updateNiveau($clientId);
    }

    public function deductPoints(int $clientId, int $points): bool
    {
        $client = $this->getById($clientId);
        if (!$client || $client['points'] < $points)
            return false;
        $this->db->execute(
            "UPDATE clients SET points = points - ? WHERE id = ?",
            [$points, $clientId]
        );
        $this->updateNiveau($clientId);
        return true;
    }

    private function updateNiveau(int $clientId): void
    {
        $client = $this->getById($clientId);
        if (!$client)
            return;
        $pts = $client['points'];
        if ($pts >= GOLD_THRESHOLD)
            $niveau = 'gold';
        elseif ($pts >= SILVER_THRESHOLD)
            $niveau = 'silver';
        else
            $niveau = 'bronze';
        $this->db->execute("UPDATE clients SET niveau_fidelite = ? WHERE id = ?", [$niveau, $clientId]);
    }

    public function getWithVehicules(int $id): ?array
    {
        $client = $this->getById($id);
        if (!$client)
            return null;
        $client['vehicules'] = $this->db->query(
            "SELECT * FROM vehicules WHERE client_id = ? ORDER BY id DESC",
            [$id]
        );
        $client['transactions'] = $this->db->query(
            "SELECT ft.*, c.total as commande_total FROM fidelite_transactions ft
             LEFT JOIN commandes c ON ft.commande_id = c.id
             WHERE ft.client_id = ? ORDER BY ft.created_at DESC LIMIT 10",
            [$id]
        );
        $client['commandes'] = $this->db->query(
            "SELECT co.*, GROUP_CONCAT(s.nom SEPARATOR ', ') as services_noms
             FROM commandes co
             LEFT JOIN commande_services cs ON co.id = cs.commande_id
             LEFT JOIN services s ON cs.service_id = s.id
             WHERE co.client_id = ? GROUP BY co.id ORDER BY co.created_at DESC LIMIT 10",
            [$id]
        );
        return $client;
    }

    public function count(): int
    {
        $row = $this->db->queryOne("SELECT COUNT(*) as total FROM clients");
        return (int) ($row['total'] ?? 0);
    }
}
