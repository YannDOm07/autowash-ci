<?php $pageTitle = 'Modifier Service'; ?>
<div style="max-width:600px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="<?= BASE_URL ?>services" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
        <h2 class="section-heading" style="margin:0">Modifier <span>Service</span></h2>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>services/edit?id=<?= $service['id'] ?>">

                <div class="form-group">
                    <label class="form-label">Nom du service <span class="required">*</span></label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($service['nom']) ?>"
                        required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Catégorie <span class="required">*</span></label>
                        <select name="categorie" class="form-control" required>
                            <option value="lavage" <?= $service['categorie'] == 'lavage' ? 'selected' : '' ?>>Lavage
                                Classique</option>
                            <option value="nettoyage" <?= $service['categorie'] == 'nettoyage' ? 'selected' : '' ?>
                                >Nettoyage Intérieur</option>
                            <option value="traitement" <?= $service['categorie'] == 'traitement' ? 'selected' : '' ?>
                                >Traitement & Finitions</option>
                            <option value="autre" <?= $service['categorie'] == 'autre' ? 'selected' : '' ?>>Autre
                                Prestation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Statut <span class="required">*</span></label>
                        <select name="is_active" class="form-control" required>
                            <option value="1" <?= $service['is_active'] ? 'selected' : '' ?>>Actif (Visible)</option>
                            <option value="0" <?= !$service['is_active'] ? 'selected' : '' ?>>Inactif (Masqué)</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Prix (FCFA) <span class="required">*</span></label>
                        <input type="number" name="prix" class="form-control" min="0" step="500"
                            value="<?= htmlspecialchars($service['prix']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durée estimée (minutes) <span class="required">*</span></label>
                        <input type="number" name="duree_minutes" class="form-control" min="5" step="5"
                            value="<?= htmlspecialchars($service['duree_minutes']) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description / Détails (optionnel)</label>
                    <textarea name="description" class="form-control"
                        rows="3"><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
                </div>

                <div class="btn-group" style="margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="<?= BASE_URL ?>services" class="btn btn-ghost">Annuler</a>
                </div>
            </form>

            <form method="POST" action="<?= BASE_URL ?>services/delete"
                style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
                <input type="hidden" name="id" value="<?= $service['id'] ?>">
                <p style="font-size:0.875rem;color:var(--error);margin-bottom:10px">Zone de danger :</p>
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Supprimer ce service définitivement ?')">
                    <i class="fa-solid fa-trash"></i> Supprimer ce service
                </button>
            </form>
        </div>
    </div>
</div>
