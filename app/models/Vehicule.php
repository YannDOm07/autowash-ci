<?php
/**
 * Modèle Vehicule - AutoWash CI
 */
class Vehicule
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return $this->db->query(
            "SELECT v.*, c.nom as client_nom, c.prenom as client_prenom, c.telephone as client_tel
             FROM vehicules v JOIN clients c ON v.client_id = c.id ORDER BY v.id DESC"
        );
    }

    public function getById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT v.*, c.nom as client_nom, c.prenom as client_prenom, c.telephone as client_tel
             FROM vehicules v JOIN clients c ON v.client_id = c.id WHERE v.id = ?",
            [$id]
        );
    }

    public function getByClientId(int $clientId): array
    {
        return $this->db->query("SELECT * FROM vehicules WHERE client_id = ? ORDER BY id DESC", [$clientId]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO vehicules (client_id, marque, modele, immatriculation, couleur, type_vehicule)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['client_id'],
                $data['marque'],
                $data['modele'] ?? null,
                $data['immatriculation'] ?? null,
                $data['couleur'] ?? null,
                $data['type_vehicule'] ?? 'berline'
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->db->execute(
            "UPDATE vehicules SET marque=?, modele=?, immatriculation=?, couleur=?, type_vehicule=? WHERE id=?",
            [$data['marque'], $data['modele'] ?? null, $data['immatriculation'] ?? null, $data['couleur'] ?? null, $data['type_vehicule'] ?? 'berline', $id]
        ) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->db->execute("DELETE FROM vehicules WHERE id = ?", [$id]) > 0;
    }

    public function getTypes(): array
    {
        return ['berline', 'suv', 'pickup', 'moto', 'camion', 'autre'];
    }
}
