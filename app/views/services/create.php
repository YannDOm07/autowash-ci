<?php $pageTitle = 'Nouveau Service'; ?>
<div style="max-width:600px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="<?= BASE_URL ?>services" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
        <h2 class="section-heading" style="margin:0">Nouveau <span>Service</span></h2>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>services/create">

                <div class="form-group">
                    <label class="form-label">Nom du service <span class="required">*</span></label>
                    <input type="text" name="nom" class="form-control"
                        placeholder="Ex: Lavage complet (Intérieur + Extérieur)" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Catégorie <span class="required">*</span></label>
                        <select name="categorie" class="form-control" required>
                            <option value="lavage">Lavage Classique</option>
                            <option value="nettoyage">Nettoyage Intérieur</option>
                            <option value="traitement">Traitement & Finitions</option>
                            <option value="autre">Autre Prestation</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Prix (FCFA) <span class="required">*</span></label>
                        <input type="number" name="prix" class="form-control" min="0" step="500" placeholder="Ex: 5000"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durée estimée (minutes) <span class="required">*</span></label>
                        <input type="number" name="duree_minutes" class="form-control" min="5" step="5" value="30"
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description / Détails (optionnel)</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Description visible sur le portail client..."></textarea>
                </div>

                <div class="btn-group" style="margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Créer le service
                    </button>
                    <a href="<?= BASE_URL ?>services" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
