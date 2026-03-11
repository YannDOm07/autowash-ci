<?php $pageTitle = 'Ouverture de Caisse'; ?>
<div style="max-width:500px;margin:40px auto">
    <div style="text-align:center;margin-bottom:24px">
        <div style="font-size:3rem;margin-bottom:10px">🧮</div>
        <h2 class="section-heading">Ouverture de <span>Caisse</span></h2>
        <p style="color:var(--text-muted);font-size:0.875rem">Veuillez déclarer votre fond de caisse initial</p>
    </div>

    <div class="card">
        <div class="card-body" style="padding:30px">
            <form method="POST" action="<?= BASE_URL ?>caisse/ouvrir">
                <div class="form-group" style="margin-bottom:24px">
                    <label class="form-label">Fond de caisse d'ouverture (FCFA) <span class="required">*</span></label>
                    <input type="number" name="fond_ouverture" class="form-control"
                        style="font-size:1.5rem;font-weight:700;color:var(--orange);padding:16px" value="0" min="0"
                        required>
                    <p class="form-hint" style="margin-top:10px">Montant en espèces physiquement présent dans la caisse
                        au début de votre service.</p>
                </div>

                <div
                    style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.25);border-radius:12px;padding:16px;margin-bottom:24px;font-size:0.85rem;color:var(--success)">
                    <i class="fa-solid fa-info-circle"></i> Une session de caisse sera créée à votre nom (
                    <?= htmlspecialchars(Auth::getUser()['nom']) ?>). Tous les paiements en espèces de la journée y
                    seront rattachés.
                </div>

                <button type="submit" class="btn btn-success"
                    style="width:100%;justify-content:center;padding:14px;font-size:1rem">
                    <i class="fa-solid fa-lock-open"></i> Ouvrir la caisse et démarrer
                </button>
                <a href="<?= BASE_URL ?>dashboard" class="btn btn-ghost"
                    style="width:100%;justify-content:center;margin-top:10px">Annuler</a>
            </form>
        </div>
    </div>
</div>
