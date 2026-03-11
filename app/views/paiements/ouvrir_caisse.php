<?php
$pageTitle = 'Ouverture de Caisse';
?>
<div class="card" style="max-width: 600px; margin: 0 auto; margin-top: 40px;">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-cash-register"></i> Ouverture de Caisse</h2>
    </div>
    <div class="card-body">
        <?php if (isset($caisseOuverte) && $caisseOuverte): ?>
            <div class="alert alert-warning">
                <i class="fa-solid fa-exclamation-triangle"></i>
                Une session de caisse est déjà ouverte depuis le
                <?= date('d/m/Y H:i', strtotime($caisseOuverte['date_ouverture'])) ?> (Fond:
                <?= number_format($caisseOuverte['fond_ouverture'], 0, ',', ' ') ?> FCFA).
            </div>
            <a href="<?= BASE_URL ?>dashboard" class="btn btn-primary" style="display:block; text-align:center;">Retour au
                Tableau de Bord</a>
        <?php else: ?>
            <p style="color:var(--text-muted); margin-bottom: 20px;">Veuillez déclarer votre fond de caisse initial pour
                commencer la journée.</p>
            <form action="<?= BASE_URL ?>caisse/ouvrir" method="POST">
                <div class="form-group">
                    <label class="form-label">Fond d'ouverture (FCFA) <span class="required">*</span></label>
                    <div class="search-bar" style="border-radius: 10px;">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <input type="number" name="fond_ouverture" class="form-control"
                            style="border:none; background:none; padding:0" value="0" min="0" required>
                    </div>
                    <div class="form-hint">Entrez 0 si vous commencez sans monnaie.</div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-success" style="flex: 1; justify-content:center;"><i
                            class="fa-solid fa-check"></i> Ouvrir la Caisse</button>
                    <a href="<?= BASE_URL ?>dashboard" class="btn btn-ghost"
                        style="flex: 1; justify-content:center;">Annuler</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
