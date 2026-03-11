<?php
/**
 * Modèle Service - AutoWash CI
 */
class Service
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(bool $actifOnly = false): array
    {
        $sql = "SELECT * FROM services";
        if ($actifOnly)
            $sql .= " WHERE actif = 1";
        $sql .= " ORDER BY categorie, prix ASC";
        return $this->db->query($sql);
    }

    public function getById(int $id): ?array
    {
        return $this->db->queryOne("SELECT * FROM services WHERE id = ?", [$id]);
    }

    public function getByCategorie(string $categorie): array
    {
        return $this->db->query("SELECT * FROM services WHERE categorie = ? AND actif = 1 ORDER BY prix", [$categorie]);
    }

    public function getAllGroupedByCategorie(): array
    {
        $services = $this->getAll(true);
        $grouped = [];
        foreach ($services as $s) {
            $grouped[$s['categorie']][] = $s;
        }
        return $grouped;
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO services (nom, description, prix, duree_minutes, categorie) VALUES (?, ?, ?, ?, ?)",
            [$data['nom'], $data['description'] ?? null, $data['prix'], $data['duree_minutes'] ?? 30, $data['categorie'] ?? 'lavage']
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->db->execute(
            "UPDATE services SET nom=?, description=?, prix=?, duree_minutes=?, categorie=?, actif=? WHERE id=?",
            [$data['nom'], $data['description'] ?? null, $data['prix'], $data['duree_minutes'] ?? 30, $data['categorie'] ?? 'lavage', $data['actif'] ?? 1, $id]
        ) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->db->execute("DELETE FROM services WHERE id = ?", [$id]) > 0;
    }

    public function getCategories(): array
    {
        return ['lavage', 'nettoyage', 'polishing', 'forfait', 'autre'];
    }

    public function count(): int
    {
        return (int) ($this->db->queryOne("SELECT COUNT(*) as t FROM services WHERE actif=1")['t'] ?? 0);
    }
}
