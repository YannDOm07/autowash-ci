<?php
/**
 * Modèle Paiement - AutoWash CI
 */
class Paiement
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO paiements (commande_id, montant, mode_paiement, statut, reference_mobile, numero_mobile, caissier_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['commande_id'],
                $data['montant'],
                $data['mode_paiement'],
                $data['statut'] ?? 'en_attente',
                $data['reference_mobile'] ?? null,
                $data['numero_mobile'] ?? null,
                $data['caissier_id']
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function confirmer(int $id, string $reference = null): bool
    {
        return $this->db->execute(
            "UPDATE paiements SET statut='confirme', reference_mobile=COALESCE(?, reference_mobile) WHERE id=?",
            [$reference, $id]
        ) > 0;
    }

    public function getByCommande(int $commandeId): ?array
    {
        return $this->db->queryOne("SELECT * FROM paiements WHERE commande_id = ? ORDER BY id DESC LIMIT 1", [$commandeId]);
    }

    // Simuler un paiement Mobile Money (génère une référence fictive)
    public function simulerMobileMoney(string $mode, string $numero, float $montant): array
    {
        $prefix = $mode === 'orange_money' ? 'OM' : 'MM';
        $reference = $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
        // Simulation d'un délai réseau
        return [
            'success' => true,
            'reference' => $reference,
            'message' => sprintf(
                'Un code USSD a été envoyé au %s. Montant: %s FCFA. Référence: %s',
                $numero,
                number_format($montant, 0, ',', ' '),
                $reference
            ),
            'ussd_instruction' => $mode === 'orange_money'
                ? '#144*4*8*' . $montant . '#'
                : '*155*4*' . $montant . '#'
        ];
    }

    public function getSessionCaisseOuverte(int $userId): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM caisse_sessions WHERE user_id = ? AND statut = 'ouverte' ORDER BY id DESC LIMIT 1",
            [$userId]
        );
    }

    public function ouvrirCaisse(int $userId, float $fondOuverture): int
    {
        $this->db->execute(
            "INSERT INTO caisse_sessions (user_id, fond_ouverture) VALUES (?, ?)",
            [$userId, $fondOuverture]
        );
        return (int) $this->db->lastInsertId();
    }

    public function fermerCaisse(int $sessionId): void
    {
        $stats = $this->db->queryOne(
            "SELECT SUM(CASE WHEN p.mode_paiement='especes' THEN p.montant ELSE 0 END) as total_especes,
             SUM(CASE WHEN p.mode_paiement!='especes' THEN p.montant ELSE 0 END) as total_mobile
             FROM paiements p
             JOIN commandes co ON p.commande_id = co.id
             WHERE p.statut='confirme' AND DATE(p.created_at) = CURDATE()"
        );
        $session = $this->db->queryOne("SELECT * FROM caisse_sessions WHERE id = ?", [$sessionId]);
        $fondFermeture = ($session['fond_ouverture'] ?? 0) + ($stats['total_especes'] ?? 0);
        $this->db->execute(
            "UPDATE caisse_sessions SET statut='fermee', date_fermeture=NOW(), 
             fond_fermeture=?, total_especes=?, total_mobile=? WHERE id=?",
            [$fondFermeture, $stats['total_especes'] ?? 0, $stats['total_mobile'] ?? 0, $sessionId]
        );
    }

    public function updateCaisseOnPaiement(int $sessionId, float $montant, string $mode): void
    {
        if ($mode === 'especes') {
            $this->db->execute("UPDATE caisse_sessions SET total_especes = total_especes + ? WHERE id = ?", [$montant, $sessionId]);
        } else {
            $this->db->execute("UPDATE caisse_sessions SET total_mobile = total_mobile + ? WHERE id = ?", [$montant, $sessionId]);
        }
    }

    // Stats pour le reporting
    public function getStatsPeriode(string $debut, string $fin): array
    {
        return $this->db->queryOne(
            "SELECT 
             SUM(p.montant) as total_ca,
             SUM(CASE WHEN p.mode_paiement='especes' THEN p.montant ELSE 0 END) as total_especes,
             SUM(CASE WHEN p.mode_paiement='orange_money' THEN p.montant ELSE 0 END) as total_orange,
             SUM(CASE WHEN p.mode_paiement='moov_money' THEN p.montant ELSE 0 END) as total_moov,
             COUNT(p.id) as nb_transactions
             FROM paiements p WHERE p.statut='confirme' AND DATE(p.created_at) BETWEEN ? AND ?",
            [$debut, $fin]
        ) ?? [];
    }
}
