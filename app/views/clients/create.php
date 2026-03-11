<?php $pageTitle = 'Nouveau Client'; ?>
<div style="max-width:600px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="<?= BASE_URL ?>clients" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
        <h2 class="section-heading" style="margin:0">Nouveau <span>Client</span></h2>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-user-plus"></i> Informations du client</div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>clients/create">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex: KONÉ" required id="nom">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control" placeholder="Ex: Amadou" id="prenom">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone <span class="required">*</span></label>
                    <input type="tel" name="telephone" class="form-control" placeholder="07 00 00 00 00" required
                        id="telephone" pattern="[0-9\s\+\-]{8,15}">
                    <p class="form-hint">📱 Ce numéro sera la <strong>carte fidélité</strong> du client</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Email <small style="color:var(--text-muted)">(optionnel)</small></label>
                    <input type="email" name="email" class="form-control" placeholder="client@email.com" id="email">
                </div>
                <div class="btn-group" style="margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Créer le client
                    </button>
                    <a href="<?= BASE_URL ?>clients" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
