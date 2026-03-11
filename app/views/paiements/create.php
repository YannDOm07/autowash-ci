<?php $pageTitle = 'Paiement'; ?>
<?php
$user = Auth::getUser();
$caisseOuverte = (new Paiement())->getSessionCaisseOuverte($user['id']);
?>
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
    <a href="<?= BASE_URL ?>commandes/show?id=<?= $commande['id'] ?>" class="btn btn-ghost btn-sm"><i
            class="fa-solid fa-arrow-left"></i></a>
    <h2 class="section-heading" style="margin:0">Paiement <span>Commande #
            <?= $commande['id'] ?>
        </span></h2>
</div>

<?php if (!$caisseOuverte): ?>
    <div class="alert alert-warning">
        <i class="fa-solid fa-exclamation-triangle"></i>
        Caisse non ouverte. <a href="<?= BASE_URL ?>caisse/ouvrir" style="color:inherit;text-decoration:underline">Ouvrez la
            caisse</a> avant d'encaisser.
    </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px">
    <div>
        <!-- Résumé commande -->
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-receipt"></i> Résumé de la commande</div>
            </div>
            <div class="card-body">
                <div style="display:flex;gap:20px;margin-bottom:20px">
                    <div style="flex:1">
                        <div style="font-size:0.8rem;color:var(--text-muted)">Client</div>
                        <div style="font-weight:700;color:var(--white)">
                            <?= htmlspecialchars($commande['client_nom'] . ' ' . ($commande['client_prenom'] ?? '')) ?>
                        </div>
                        <div style="font-size:0.825rem;color:var(--text-muted)">
                            <?= htmlspecialchars($commande['client_tel']) ?>
                        </div>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:0.8rem;color:var(--text-muted)">Véhicule</div>
                        <div style="font-weight:700;color:var(--white)">
                            <?= htmlspecialchars($commande['marque'] . ' ' . ($commande['modele'] ?? '')) ?>
                        </div>
                        <div style="font-size:0.825rem;color:var(--text-muted)">
                            <?= htmlspecialchars($commande['immatriculation'] ?? '') ?> ·
                            <?= htmlspecialchars($commande['couleur'] ?? '') ?>
                        </div>
                    </div>
                </div>
                <?php foreach ($commande['services'] as $s): ?>
                    <div
                        style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);font-size:0.875rem">
                        <span>
                            <?= htmlspecialchars($s['nom']) ?>
                        </span>
                        <span style="font-weight:700">
                            <?= number_format($s['prix_unitaire'], 0, ',', ' ') ?> FCFA
                        </span>
                    </div>
                <?php endforeach; ?>
                <div style="display:flex;justify-content:space-between;padding:14px 0;font-size:1.1rem">
                    <span style="font-weight:700">TOTAL</span>
                    <span style="font-weight:800;color:var(--orange);font-size:1.4rem">
                        <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA
                    </span>
                </div>
                <div
                    style="padding:10px;background:rgba(255,215,0,0.08);border-radius:8px;font-size:0.8rem;color:var(--gold)">
                    <i class="fa-solid fa-star"></i> Ce paiement rapportera <strong>
                        <?= floor($commande['total'] / 1000) ?> points
                    </strong> de fidélité
                </div>
            </div>
        </div>

        <!-- Choix mode paiement -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-credit-card"></i> Mode de paiement</div>
            </div>
            <div class="card-body">
                <div id="modeSelector"
                    style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px">
                    <?php $modes = [
                        'especes' => ['🪙', 'Espèces', 'Paiement en main propre', 'border-color:var(--orange);background:rgba(255,107,0,0.08)'],
                        'orange_money' => ['🔶', 'Orange Money', '*#144# USSD', ''],
                        'moov_money' => ['🟢', 'Moov Money / Flooz', '*155# USSD', ''],
                    ]; ?>
                    <?php foreach ($modes as $code => [$emoji, $label, $sub, $activeStyle]): ?>
                        <button type="button" onclick="selectMode('<?= $code ?>')" id="mode-<?= $code ?>"
                            style="padding:16px;border-radius:12px;border:2px solid var(--border);background:transparent;cursor:pointer;transition:var(--transition);<?= $code === 'especes' ? 'border-color:var(--orange);background:rgba(255,107,0,0.08)' : '' ?>"
                            class="mode-btn">
                            <div style="font-size:1.8rem;margin-bottom:6px">
                                <?= $emoji ?>
                            </div>
                            <div style="font-weight:700;color:var(--white);font-size:0.875rem">
                                <?= $label ?>
                            </div>
                            <div style="font-size:0.72rem;color:var(--text-muted)">
                                <?= $sub ?>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Form espèces -->
                <form method="POST" action="<?= BASE_URL ?>paiements/create" id="formEspeces">
                    <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                    <input type="hidden" name="mode_paiement" value="especes">
                    <input type="hidden" name="montant" value="<?= $commande['total'] ?>">
                    <div id="sectionEspeces">
                        <div class="form-group">
                            <label class="form-label">Montant reçu (FCFA)</label>
                            <input type="number" id="montantRecu" class="form-control" value="<?= $commande['total'] ?>"
                                min="<?= $commande['total'] ?>" oninput="calcMonnaie()" placeholder="Montant reçu">
                        </div>
                        <div
                            style="display:flex;justify-content:space-between;padding:12px;background:var(--dark-3);border-radius:10px;margin-bottom:16px">
                            <span style="color:var(--text-muted)">Monnaie à rendre</span>
                            <span id="monnaie" style="font-weight:700;color:var(--success)">0 FCFA</span>
                        </div>
                        <button type="submit" class="btn btn-success"
                            style="width:100%;justify-content:center;padding:14px;font-size:1rem" <?= !$caisseOuverte ? 'disabled' : '' ?>>
                            <i class="fa-solid fa-check-circle"></i> Confirmer le paiement espèces
                        </button>
                    </div>
                </form>

                <!-- Form Mobile Money -->
                <form method="POST" action="<?= BASE_URL ?>paiements/create" id="formMobile" style="display:none">
                    <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                    <input type="hidden" name="mode_paiement" id="mobileModeInput" value="orange_money">
                    <input type="hidden" name="montant" value="<?= $commande['total'] ?>">
                    <div id="sectionMobile">
                        <div
                            style="padding:16px;border-radius:12px;border:1px solid rgba(255,107,0,0.3);background:rgba(255,107,0,0.05);margin-bottom:16px;text-align:center">
                            <div style="font-size:0.875rem;color:var(--text-muted)">Montant à encaisser</div>
                            <div style="font-size:1.8rem;font-weight:800;color:var(--orange)">
                                <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Numéro Mobile Money client <span class="required">*</span></label>
                            <div style="display:flex;gap:10px">
                                <input type="tel" name="numero_mobile" id="numMobile" class="form-control"
                                    placeholder="07 XX XX XX XX"
                                    value="<?= htmlspecialchars($commande['client_tel']) ?>" required>
                                <button type="button"
                                    onclick="document.getElementById('numMobile').value='<?= htmlspecialchars($commande['client_tel']) ?>'"
                                    class="btn btn-ghost btn-sm">
                                    <i class="fa-solid fa-rotate"></i>
                                </button>
                            </div>
                            <p class="form-hint">Pré-rempli avec le numéro du client</p>
                        </div>
                        <div id="ussdBox"
                            style="display:none;padding:14px;background:var(--dark-3);border-radius:10px;margin-bottom:16px;font-family:monospace;font-size:0.875rem;color:var(--orange)">
                        </div>
                        <button type="submit" class="btn btn-primary"
                            style="width:100%;justify-content:center;padding:14px;font-size:1rem" <?= !$caisseOuverte ? 'disabled' : '' ?>>
                            <i class="fa-solid fa-mobile-alt"></i> Lancer la demande Mobile Money
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar info client -->
    <div>
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-star"></i> Compte fidélité</div>
            </div>
            <div class="card-body">
                <div style="text-align:center;padding:16px">
                    <div style="font-size:2rem;font-weight:800;color:var(--gold)">
                        <?= $commande['points'] ?? 0 ?> pts
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-muted)">Solde actuel</div>
                    <span class="badge badge-<?= $commande['niveau_fidelite'] ?? 'bronze' ?>" style="margin-top:8px">
                        <?= match ($commande['niveau_fidelite'] ?? 'bronze') { 'gold' => '🥇 Gold', 'silver' => '🥈 Silver', default => '🥉 Bronze'} ?>
                    </span>
                </div>
                <hr style="border-color:var(--border)">
                <div style="text-align:center;padding:16px 0">
                    <div style="color:var(--success);font-size:1.1rem;font-weight:700">+
                        <?= floor($commande['total'] / 1000) ?> pts
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-muted)">Points à ajouter après ce paiement</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectMode(mode) {
        document.querySelectorAll('.mode-btn').forEach(b => {
            b.style.borderColor = 'var(--border)';
            b.style.background = 'transparent';
        });
        document.getElementById('mode-' + mode).style.borderColor = 'var(--orange)';
        document.getElementById('mode-' + mode).style.background = 'rgba(255,107,0,0.08)';

        if (mode === 'especes') {
            document.getElementById('formEspeces').style.display = 'block';
            document.getElementById('formMobile').style.display = 'none';
        } else {
            document.getElementById('formEspeces').style.display = 'none';
            document.getElementById('formMobile').style.display = 'block';
            document.getElementById('mobileModeInput').value = mode;
            const ussd = mode === 'orange_money'
                ? '#144*4*8*<?= $commande['total'] ?>#'
      : '*155*4*<?= $commande['total'] ?>#';
            document.getElementById('ussdBox').textContent = '📱 Code USSD : ' + ussd;
            document.getElementById('ussdBox').style.display = 'block';
        }
    }

    function calcMonnaie() {
        const recu = parseInt(document.getElementById('montantRecu').value) || 0;
        const total = <?= $commande['total'] ?>;
        const monnaie = recu - total;
        const el = document.getElementById('monnaie');
        el.textContent = (monnaie >= 0 ? monnaie : 0).toLocaleString('fr-FR') + ' FCFA';
        el.style.color = monnaie >= 0 ? 'var(--success)' : 'var(--error)';
    }
</script>
