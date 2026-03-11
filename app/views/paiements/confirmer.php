<?php $pageTitle = 'Confirmation Mobile Money'; ?>
<div style="max-width:500px;margin:0 auto;padding-top:40px">
    <div class="card" style="text-align:center">
        <div class="card-body" style="padding:40px">
            <?php if ($pending): ?>
                <div
                    style="width:70px;height:70px;background:rgba(255,107,0,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;animation:pulse-orange 2s infinite">
                    📱
                </div>
                <h3 style="font-size:1.3rem;font-weight:700;color:var(--white);margin-bottom:10px">Demande envoyée</h3>
                <p style="color:var(--text-muted);font-size:0.875rem;margin-bottom:24px">
                    <?= htmlspecialchars($pending['message']) ?>
                </p>

                <div style="background:var(--dark-3);border-radius:12px;padding:16px;margin-bottom:24px;text-align:left">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:0.875rem">
                        <span style="color:var(--text-muted)">Mode</span>
                        <strong>
                            <?= $pending['mode'] === 'orange_money' ? '🔶 Orange Money' : '🟢 Moov Money' ?>
                        </strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:0.875rem">
                        <span style="color:var(--text-muted)">Montant</span>
                        <strong style="color:var(--orange)">
                            <?= number_format($pending['montant'], 0, ',', ' ') ?> FCFA
                        </strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                        <span style="color:var(--text-muted)">Référence</span>
                        <span style="font-family:monospace;color:var(--success)">
                            <?= htmlspecialchars($pending['reference']) ?>
                        </span>
                    </div>
                </div>

                <div
                    style="background:rgba(255,215,0,0.06);border:1px solid rgba(255,215,0,0.2);border-radius:10px;padding:14px;margin-bottom:24px;font-size:0.85rem;color:var(--gold)">
                    📲 Code USSD : <strong>
                        <?= htmlspecialchars($pending['ussd'] ?? '') ?>
                    </strong>
                    <br><span style="color:var(--text-muted);font-size:0.8rem">Le client doit confirmer depuis son
                        téléphone</span>
                </div>

                <p style="font-size:0.875rem;color:var(--text-muted);margin-bottom:20px">
                    Une fois que le client a confirmé le paiement sur son téléphone, cliquez sur le bouton ci-dessous.
                </p>

                <form method="POST" action="<?= BASE_URL ?>paiements/confirmer?id=<?= $paiementId ?>">
                    <button type="submit" class="btn btn-success"
                        style="width:100%;padding:14px;font-size:1rem;justify-content:center">
                        <i class="fa-solid fa-check-circle"></i> Confirmer le paiement reçu
                    </button>
                </form>
                <a href="<?= BASE_URL ?>commandes" class="btn btn-ghost"
                    style="width:100%;justify-content:center;margin-top:10px">
                    Annuler
                </a>
            <?php else: ?>
                <p style="color:var(--error)">Session expirée. Veuillez recommencer.</p>
                <a href="<?= BASE_URL ?>commandes" class="btn btn-primary" style="margin-top:16px">Retour aux commandes</a>
            <?php endif; ?>
        </div>
    </div>
</div>
