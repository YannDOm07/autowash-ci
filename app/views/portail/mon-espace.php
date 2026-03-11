<?php $pageTitle = 'Mon Espace Client'; ?>
<style>
    .espace-navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 40px;
        background: rgba(22, 25, 33, 0.95);
        backdrop-filter: blur(10px);
        position: sticky;
        top: 0;
        z-index: 100;
        border-bottom: 1px solid var(--border);
    }

    .client-hero {
        background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark) 100%);
        padding: 50px 20px 60px;
        text-align: center;
        border-bottom: 1px solid var(--border);
        position: relative;
    }

    .avatar-circle {
        width: 80px;
        height: 80px;
        background: var(--orange);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        color: white;
        margin: 0 auto 16px;
        box-shadow: 0 8px 24px rgba(255, 107, 0, 0.3);
    }

    .fidelite-card {
        background: linear-gradient(135deg, #1A1C23 0%, #161921 100%);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 36px;
        max-width: 600px;
        margin: -35px auto 30px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }

    .fidelite-badge {
        position: absolute;
        top: -15px;
        right: -15px;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        transform: rotate(15deg);
    }

    .bg-gold {
        background: rgba(255, 215, 0, 0.1);
        border: 2px solid var(--gold);
    }

    .bg-silver {
        background: rgba(192, 192, 192, 0.1);
        border: 2px solid silver;
    }

    .bg-bronze {
        background: rgba(205, 127, 50, 0.1);
        border: 2px solid #cd7f32;
    }

    .espace-main {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px 60px;
    }

    .espace-section {
        margin-bottom: 30px;
    }

    .espace-section-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .espace-section-title i {
        color: var(--orange);
    }

    .vehicule-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px;
    }

    .vehicule-item {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: var(--transition);
    }

    .vehicule-item:hover {
        border-color: var(--orange);
    }

    .vehicule-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 107, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: var(--orange);
        flex-shrink: 0;
    }

    .commande-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        background: var(--dark-3);
        border-radius: 12px;
        margin-bottom: 10px;
        transition: var(--transition);
    }

    .commande-row:hover {
        background: var(--dark-2);
    }

    .historique-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
    }

    .historique-row:last-child {
        border-bottom: none;
    }

    .rdv-card {
        background: rgba(255, 107, 0, 0.05);
        border: 1px solid rgba(255, 107, 0, 0.2);
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 30px;
    }

    .action-btn {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px 18px;
        text-align: center;
        text-decoration: none;
        color: var(--white);
        font-weight: 600;
        transition: var(--transition);
        display: block;
    }

    .action-btn:hover {
        border-color: var(--orange);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 107, 0, 0.1);
    }

    .action-btn i {
        display: block;
        font-size: 1.8rem;
        color: var(--orange);
        margin-bottom: 10px;
    }

    /* Modal paiement RDV */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 999;
        justify-content: center;
        align-items: center;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-box {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 30px;
        max-width: 420px;
        width: 90%;
    }

    /* Modal ajout véhicule */
    .veh-modal-box {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 36px;
        max-width: 520px;
        width: 95%;
        max-height: 90vh;
        overflow-y: auto;
        animation: slideUp 0.35s ease;
    }

    .veh-form-group {
        margin-bottom: 18px;
    }

    .veh-form-group label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 7px;
    }

    .veh-form-control {
        width: 100%;
        padding: 13px 16px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 10px;
        color: var(--white);
        font-size: 0.95rem;
        font-family: 'Outfit', sans-serif;
        transition: border-color 0.25s;
        box-sizing: border-box;
    }

    .veh-form-control:focus {
        outline: none;
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(255,107,0,0.13);
    }

    .veh-form-control option {
        background: #1a1c23;
    }

    .veh-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .btn-add-veh {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,107,0,0.12);
        border: 1px solid rgba(255,107,0,0.3);
        border-radius: 8px;
        color: var(--orange);
        font-size: 0.82rem;
        font-weight: 700;
        padding: 6px 12px;
        cursor: pointer;
        transition: background 0.25s, transform 0.2s;
        text-decoration: none;
    }

    .btn-add-veh:hover {
        background: rgba(255,107,0,0.2);
        transform: translateY(-1px);
    }
</style>

<nav class="espace-navbar">
    <div
        style="display:flex;align-items:center;gap:10px;font-family:'Outfit',sans-serif;font-weight:800;font-size:1.4rem;color:var(--white)">
        <span style="font-size:1.6rem">🚗</span> AutoWash CI
    </div>
    <div style="display:flex;gap:12px;align-items:center">
        <a href="<?= BASE_URL ?>portail" class="btn btn-ghost btn-sm"><i class="fa-solid fa-home"></i> Accueil</a>
        <a href="<?= BASE_URL ?>portail/catalogue" class="btn btn-ghost btn-sm"><i class="fa-solid fa-list"></i>
            Catalogue</a>
        <a href="<?= BASE_URL ?>login" class="btn btn-primary btn-sm"><i class="fa-solid fa-lock"></i> Espace Pro</a>
        <a href="<?= BASE_URL ?>portail/deconnexion" class="btn btn-ghost btn-sm" style="color:var(--error)"><i
                class="fa-solid fa-sign-out-alt"></i> Déconnexion</a>
    </div>
</nav>

<!-- Hero Client -->
<div class="client-hero animate-fade">
    <div class="avatar-circle">
        <?= strtoupper(mb_substr($client['nom'], 0, 1)) ?>
    </div>
    <h1 style="font-family:'Outfit',sans-serif;font-size:2rem;color:white;margin-bottom:4px">
        Bonjour,
        <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?> 👋
    </h1>
    <p style="color:var(--text-muted)">
        <i class="fa-solid fa-phone"></i>
        <?= htmlspecialchars($client['telephone']) ?>
        <?php if (!empty($client['email'])): ?>
            &nbsp;·&nbsp; <i class="fa-solid fa-envelope"></i>
            <?= htmlspecialchars($client['email']) ?>
        <?php endif; ?>
    </p>
</div>

<!-- Carte Fidélité -->
<?php
$niveau = $client['niveau_fidelite'];
$badgeCls = match ($niveau) { 'gold' => 'bg-gold', 'silver' => 'bg-silver', default => 'bg-bronze'};
$badgeEmoji = match ($niveau) { 'gold' => '🥇', 'silver' => '🥈', default => '🥉'};
$pct = $niveau !== 'gold'
    ? min(100, round(($client['points'] / ($niveau === 'bronze' ? SILVER_THRESHOLD : GOLD_THRESHOLD)) * 100))
    : 100;
?>
<div class="fidelite-card animate-fade">
    <div class="fidelite-badge <?= $badgeCls ?>">
        <?= $badgeEmoji ?>
    </div>
    <div
        style="font-size:0.85rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;font-weight:700">
        Votre carte de fidélité</div>
    <div
        style="font-size:3.2rem;font-weight:800;font-family:'Outfit',sans-serif;color:var(--gold);margin:8px 0;line-height:1">
        <?= $client['points'] ?> <span style="font-size:1.1rem;color:var(--text-muted)">Points</span>
    </div>
    <div class="progress-bar" style="height:12px;margin:16px 0">
        <div class="progress-fill <?= $niveau ?>" style="width:<?= $pct ?>%"></div>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:0.85rem">
        <span style="color:var(--white);font-weight:600">Niveau
            <?= ucfirst($niveau) ?>
        </span>
        <span style="color:var(--text-muted)">
            <?php if ($ptsNext !== null): ?>
                Encore
                <?= $ptsNext ?> pts pour le niveau suivant
            <?php else: ?>
                Niveau maximum atteint ! 🏆
            <?php endif; ?>
        </span>
    </div>
    <?php if (isset($niveauInfo['reward'])): ?>
        <div
            style="margin-top:14px;padding:10px 16px;background:rgba(255,215,0,0.08);border-radius:10px;font-size:0.85rem;color:var(--gold)">
            <i class="fa-solid fa-gift"></i> Récompense :
            <?= htmlspecialchars($niveauInfo['reward']) ?>
        </div>
    <?php endif; ?>
</div>

<!-- Actions rapides -->
<div class="espace-main">
    <div class="actions-grid animate-fade">
        <a href="<?= BASE_URL ?>portail/rdv" class="action-btn">
            <i class="fa-solid fa-calendar-plus"></i>
            Prendre un Rendez-vous
        </a>
        <a href="<?= BASE_URL ?>portail/catalogue" class="action-btn">
            <i class="fa-solid fa-tags"></i>
            Voir le Catalogue
        </a>
        <a href="#historique" class="action-btn">
            <i class="fa-solid fa-clock-rotate-left"></i>
            Mon Historique
        </a>
        <a href="#" onclick="openVehModal(); return false;" class="action-btn">
            <i class="fa-solid fa-car-on"></i>
            Ajouter un Véhicule
        </a>
    </div>

    <!-- Rendez-vous à venir -->
    <?php if (!empty($rdvs)): ?>
        <div class="espace-section animate-fade">
            <div class="espace-section-title"><i class="fa-solid fa-calendar-check"></i> Rendez-vous à venir</div>
            <?php foreach ($rdvs as $r): ?>
                <div class="rdv-card">
                    <div>
                        <div style="font-weight:700;color:var(--white);margin-bottom:4px">
                            <i class="fa-solid fa-clock" style="color:var(--orange)"></i>
                            <?= date('d M Y à H:i', strtotime($r['date_rdv'])) ?>
                        </div>
                        <?php if (!empty($r['marque'])): ?>
                            <div style="font-size:0.85rem;color:var(--text-muted)">
                                <i class="fa-solid fa-car"></i>
                                <?= htmlspecialchars($r['marque'] . ' ' . ($r['immatriculation'] ?? '')) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($r['services_notes'])): ?>
                            <div style="font-size:0.82rem;color:var(--orange);margin-top:4px">
                                <?= htmlspecialchars($r['services_notes']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="badge badge-success">
                            <?= ucfirst($r['statut']) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Véhicules -->
    <div class="espace-section animate-fade">
        <div class="espace-section-title">
            <i class="fa-solid fa-car-side"></i> Mes Véhicules
            <button onclick="openVehModal()" class="btn-add-veh" style="margin-left:auto">
                <i class="fa-solid fa-plus"></i> Ajouter
            </button>
        </div>
        <?php if (empty($vehicules)): ?>
            <div style="text-align:center;padding:30px;background:rgba(255,255,255,0.02);border-radius:14px;border:1px dashed rgba(255,255,255,0.08)">
                <i class="fa-solid fa-car" style="font-size:2rem;color:var(--text-muted);margin-bottom:14px;display:block"></i>
                <p style="color:var(--text-muted);margin-bottom:16px">Aucun véhicule enregistré.<br><small>Ajoutez votre premier véhicule pour faciliter vos prises de rendez-vous.</small></p>
                <button onclick="openVehModal()" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i> Ajouter mon premier véhicule
                </button>
            </div>
        <?php else: ?>
            <div class="vehicule-list">
                <?php foreach ($vehicules as $v): ?>
                    <div class="vehicule-item">
                        <div class="vehicule-icon">
                            <?= match ($v['type_vehicule']) {
                                'suv' => '<i class="fa-solid fa-truck-monster"></i>',
                                'pickup' => '<i class="fa-solid fa-truck-pickup"></i>',
                                'moto' => '<i class="fa-solid fa-motorcycle"></i>',
                                'camion' => '<i class="fa-solid fa-truck"></i>',
                                default => '<i class="fa-solid fa-car"></i>'
                            } ?>
                        </div>
                        <div>
                            <div style="font-weight:700;color:var(--white);font-size:0.95rem">
                                <?= htmlspecialchars($v['marque'] . ' ' . ($v['modele'] ?? '')) ?>
                            </div>
                            <div style="font-size:0.8rem;color:var(--text-muted)">
                                <?= htmlspecialchars($v['immatriculation'] ?? 'N/A') ?>
                                <?php if (!empty($v['couleur'])): ?>
                                    &nbsp;·&nbsp; <?= htmlspecialchars($v['couleur']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Commandes récentes -->
    <div class="espace-section animate-fade" id="historique">
        <div class="espace-section-title"><i class="fa-solid fa-receipt"></i> Mes Commandes Récentes</div>
        <?php if (empty($commandes)): ?>
            <p style="color:var(--text-muted);text-align:center;padding:20px">Aucune commande pour le moment.</p>
        <?php else: ?>
            <?php foreach ($commandes as $c): ?>
                <div class="commande-row">
                    <div>
                        <div style="font-weight:700;color:var(--white);margin-bottom:4px">
                            <?= date('d M Y - H:i', strtotime($c['created_at'])) ?>
                        </div>
                        <div style="font-size:0.82rem;color:var(--text-muted)">
                            <?= htmlspecialchars(($c['marque'] ?? '') . ' ' . ($c['immatriculation'] ?? '')) ?>
                        </div>
                        <?php if (!empty($c['services_noms'])): ?>
                            <div style="font-size:0.78rem;color:var(--orange);margin-top:3px">
                                <?= htmlspecialchars(mb_strimwidth($c['services_noms'], 0, 50, '…')) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="text-align:right">
                        <div style="font-weight:800;color:var(--white);font-size:1.1rem;margin-bottom:4px">
                            <?= number_format($c['total'], 0, ',', ' ') ?> F
                        </div>
                        <span
                            class="badge badge-<?= match ($c['statut']) { 'paye' => 'success', 'annule' => 'error', 'en_cours' => 'warning', default => 'info'} ?>">
                            <?= ucfirst(str_replace('_', ' ', $c['statut'])) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Historique Fidélité -->
    <div class="espace-section animate-fade">
        <div class="espace-section-title"><i class="fa-solid fa-star"></i> Historique Fidélité</div>
        <div class="card">
            <div class="card-body" style="padding:0">
                <?php if (empty($historique)): ?>
                    <p style="color:var(--text-muted);text-align:center;padding:20px">Aucune transaction de fidélité.</p>
                <?php else: ?>
                    <?php foreach ($historique as $h): ?>
                        <div class="historique-row">
                            <div>
                                <div style="font-size:0.88rem;color:var(--white);font-weight:600">
                                    <?= htmlspecialchars($h['description'] ?? 'Transaction') ?>
                                </div>
                                <div style="font-size:0.78rem;color:var(--text-muted);margin-top:2px">
                                    <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?>
                                </div>
                            </div>
                            <div
                                style="font-weight:800;font-size:1rem;color:<?= $h['type'] === 'gain' ? 'var(--success)' : 'var(--error)' ?>">
                                <?= $h['type'] === 'gain' ? '+' : '-' ?>
                                <?= $h['points'] ?> pts
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL AJOUT VÉHICULE ===== -->
<div class="modal-overlay" id="vehModal" onclick="if(event.target===this) closeVehModal()">
    <div class="veh-modal-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
            <div>
                <div style="font-family:'Outfit',sans-serif;font-size:1.3rem;font-weight:800;color:var(--white)">
                    <i class="fa-solid fa-car" style="color:var(--orange)"></i> Ajouter un véhicule
                </div>
                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:3px">Enregistrez votre véhicule pour faciliter vos rendez-vous</div>
            </div>
            <button onclick="closeVehModal()" style="background:none;border:none;color:var(--text-muted);font-size:1.4rem;cursor:pointer;padding:4px 8px;border-radius:8px;transition:color 0.2s" onmouseover="this.style.color='white'" onmouseout="this.style.color=''">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>portail/ajouter-vehicule" method="POST">

            <div class="veh-form-group">
                <label>Type de véhicule</label>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px">
                    <?php
                    $types = [
                        'berline' => ['fa-car',          'Berline'],
                        'suv'     => ['fa-truck-monster','SUV / 4x4'],
                        'pickup'  => ['fa-truck-pickup', 'Pickup'],
                        'moto'    => ['fa-motorcycle',   'Moto'],
                        'camion'  => ['fa-truck',        'Camion'],
                        'autre'   => ['fa-car-side',     'Autre'],
                    ];
                    foreach ($types as $val => [$icon, $label]):
                    ?>
                        <label style="cursor:pointer">
                            <input type="radio" name="type_vehicule" value="<?= $val ?>" style="display:none" class="type-radio" <?= $val === 'berline' ? 'checked' : '' ?>>
                            <div class="type-btn" data-val="<?= $val ?>"
                                style="text-align:center;padding:12px 8px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.03);transition:all 0.2s;user-select:none;<?= $val === 'berline' ? 'border-color:var(--orange);background:rgba(255,107,0,0.1)' : '' ?>">
                                <i class="fa-solid <?= $icon ?>" style="font-size:1.3rem;color:var(--orange);display:block;margin-bottom:4px"></i>
                                <span style="font-size:0.75rem;color:var(--text-muted);font-weight:600"><?= $label ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="veh-grid-2">
                <div class="veh-form-group">
                    <label>Marque <span style="color:var(--orange)">*</span></label>
                    <input type="text" name="marque" class="veh-form-control" placeholder="Ex: Toyota" required autocomplete="off">
                </div>
                <div class="veh-form-group">
                    <label>Modèle <span style="font-weight:400;font-size:0.75rem">(optionnel)</span></label>
                    <input type="text" name="modele" class="veh-form-control" placeholder="Ex: Land Cruiser" autocomplete="off">
                </div>
            </div>

            <div class="veh-grid-2">
                <div class="veh-form-group">
                    <label>Immatriculation <span style="font-weight:400;font-size:0.75rem">(optionnel)</span></label>
                    <input type="text" name="immatriculation" class="veh-form-control" placeholder="Ex: AB-1234-CI" autocomplete="off" style="text-transform:uppercase">
                </div>
                <div class="veh-form-group">
                    <label>Couleur <span style="font-weight:400;font-size:0.75rem">(optionnel)</span></label>
                    <input type="text" name="couleur" class="veh-form-control" placeholder="Ex: Blanc" autocomplete="off">
                </div>
            </div>

            <div style="display:flex;gap:12px;margin-top:8px">
                <button type="button" onclick="closeVehModal()" class="btn btn-ghost" style="flex:1">Annuler</button>
                <button type="submit" class="btn btn-primary" style="flex:2">
                    <i class="fa-solid fa-plus"></i> Enregistrer le véhicule
                </button>
            </div>

        </form>
    </div>
</div>

<footer style="text-align:center;padding:30px 20px;border-top:1px solid var(--border);color:var(--text-muted);font-size:0.85rem">
    <p>© <?= date('Y') ?> AutoWash CI — Tous droits réservés.</p>
</footer>

<script>
function openVehModal() {
    document.getElementById('vehModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeVehModal() {
    document.getElementById('vehModal').classList.remove('active');
    document.body.style.overflow = '';
}
// Sélection visuelle du type de véhicule
document.querySelectorAll('.type-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.type-btn').forEach(function(btn) {
            btn.style.borderColor = 'rgba(255,255,255,0.1)';
            btn.style.background  = 'rgba(255,255,255,0.03)';
        });
        var selected = document.querySelector('.type-btn[data-val="' + this.value + '"]');
        if (selected) {
            selected.style.borderColor = 'var(--orange)';
            selected.style.background  = 'rgba(255,107,0,0.1)';
        }
    });
});
// Clic sur le cadre déclenche le radio
document.querySelectorAll('.type-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var val   = this.getAttribute('data-val');
        var radio = document.querySelector('input[name="type_vehicule"][value="' + val + '"]');
        if (radio) { radio.checked = true; radio.dispatchEvent(new Event('change')); }
    });
});
// Fermeture avec Echap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeVehModal();
});
<?php if (!empty($flash['success']) || !empty($flash['error'])): ?>
// Scroll vers le haut pour voir le flash message
window.scrollTo({top: 0, behavior: 'smooth'});
<?php endif; ?>
</script>
