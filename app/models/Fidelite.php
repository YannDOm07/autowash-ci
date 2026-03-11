<?php
/**
 * Modèle Fidelite - AutoWash CI
 */
class Fidelite
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function enregistrerGain(int $clientId, int $commandeId, int $montant): int
    {
        // 1 point pour chaque tranche de 1000 FCFA
        $points = (int) floor($montant / 1000) * POINTS_PER_1000_FCFA;
        if ($points <= 0)
            return 0;

        $this->db->execute(
            "INSERT INTO fidelite_transactions (client_id, commande_id, type, points, description)
             VALUES (?, ?, 'gain', ?, ?)",
            [$clientId, $commandeId, $points, "Points gagnés - " . number_format($montant, 0, ',', ' ') . " FCFA"]
        );

        // Mise à jour du client
        $clientModel = new Client();
        $clientModel->addPoints($clientId, $points);

        return $points;
    }

    public function echangerPoints(int $clientId, int $points, string $description): bool
    {
        $clientModel = new Client();
        if (!$clientModel->deductPoints($clientId, $points))
            return false;

        $this->db->execute(
            "INSERT INTO fidelite_transactions (client_id, type, points, description) VALUES (?, 'utilisation', ?, ?)",
            [$clientId, $points, $description]
        );
        return true;
    }

    public function getHistorique(int $clientId, int $limit = 20): array
    {
        return $this->db->query(
            "SELECT ft.*, co.total as commande_total
             FROM fidelite_transactions ft
             LEFT JOIN commandes co ON ft.commande_id = co.id
             WHERE ft.client_id = ?
             ORDER BY ft.created_at DESC LIMIT ?",
            [$clientId, $limit]
        );
    }

    public function getTopClients(int $limit = 10): array
    {
        return $this->db->query(
            "SELECT c.id, c.nom, c.prenom, c.telephone, c.points, c.niveau_fidelite,
             SUM(co.total) as total_depense,
             COUNT(DISTINCT co.id) as nb_commandes
             FROM clients c
             LEFT JOIN commandes co ON c.id = co.client_id AND co.statut = 'paye'
             GROUP BY c.id ORDER BY c.points DESC, total_depense DESC LIMIT ?",
            [$limit]
        );
    }

    public function getNiveauInfo(string $niveau): array
    {
        return FIDELITE_NIVEAUX[$niveau] ?? FIDELITE_NIVEAUX['bronze'];
    }

    public function getBadgeClass(string $niveau): string
    {
        return match ($niveau) {
            'gold' => 'badge-gold',
            'silver' => 'badge-silver',
            default => 'badge-bronze',
        };
    }

    public function getPointsForNextLevel(int $currentPoints, string $currentNiveau): ?int
    {
        return match ($currentNiveau) {
            'bronze' => SILVER_THRESHOLD - $currentPoints,
            'silver' => GOLD_THRESHOLD - $currentPoints,
            'gold' => null, // Niveau max
            default => BRONZE_THRESHOLD - $currentPoints,
        };
    }
}
