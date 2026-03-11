<?php $pageTitle = 'Mon Espace Client'; ?>
<style>
    .client-hero {
        background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark) 100%);
        padding: 60px 20px;
        text-align: center;
        border-bottom: 1px solid var(--border);
    }

    .fidelite-card {
        background: linear-gradient(135deg, #1A1C23 0%, #161921 100%);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 40px;
        max-width: 600px;
        margin: -40px auto 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }

    .fidelite-badge {
        position: absolute;
        top: -20px;
        right: -20px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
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
</style>

<div class="client-hero">
    <a href="<?= BASE_URL ?>portail" class="btn btn-ghost btn-sm" style="position:absolute;top:20px;left:20px"><i
            class="fa-solid fa-arrow-left"></i> Retour</a>
    <div
        style="width:80px;height:80px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:white;margin:0 auto 20px">
        <?= strtoupper(substr($client['nom'], 0, 1)) ?>
    </div>
    <h1 style="font-family:'Outfit',sans-serif;font-size:2rem;color:white">Bonjour,
        <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?>
    </h1>
    <p style="color:var(--text-muted)">
        <?= htmlspecialchars($client['telephone']) ?>
    </p>
</div>

<?php
$fideliteModel = new Fidelite();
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
    <div style="font-size:0.9rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;font-weight:700">
        Votre carte de fidélité</div>
    <div
        style="font-size:3.5rem;font-weight:800;font-family:'Outfit',sans-serif;color:var(--gold);margin:10px 0;line-height:1">
        <?= $client['points'] ?> <span style="font-size:1.2rem;color:var(--text-muted)">Points</span>
    </div>

    <div class="progress-bar" style="height:12px;margin:20px 0">
        <div class="progress-fill <?= $niveau ?>" style="width:<?= $pct ?>%"></div>
    </div>

    <div style="display:flex;justify-content:space-between;font-size:0.85rem">
        <span style="color:var(--white);font-weight:600">Niveau
            <?= ucfirst($niveau) ?>
        </span>
        <span style="color:var(--text-muted)">
            <?= $niveau === 'gold' ? 'Vous avez atteint le niveau maximum !' : 'Continuez à collecter des points' ?>
        </span>
    </div>
</div>

<div class="card" style="max-width:800px;margin:0 auto 40px">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Vos 5 dernières commandes</div>
    </div>
    <div class="card-body">
        <?php if (empty($commandes)): ?>
            <p style="text-align:center;color:var(--text-muted);padding:20px">Aucun lavage enregistré pour le moment.</p>
        <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:12px">
                <?php foreach ($commandes as $c): ?>
                    <div
                        style="display:flex;justify-content:space-between;align-items:center;padding:16px;background:var(--dark-3);border-radius:12px">
                        <div>
                            <div style="font-weight:700;color:var(--white);margin-bottom:4px">
                                <?= date('d M Y - H:i', strtotime($c['created_at'])) ?>
                            </div>
                            <div style="font-size:0.85rem;color:var(--text-muted)">
                                <?= htmlspecialchars($c['marque'] . ' ' . ($c['immatriculation'] ?? '')) ?>
                            </div>
                            <div style="font-size:0.75rem;color:var(--orange);margin-top:4px">
                                <?= htmlspecialchars(mb_strimwidth($c['services_noms'] ?? '', 0, 40, '…')) ?>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <div style="font-weight:800;color:var(--white);font-size:1.1rem;margin-bottom:6px">
                                <?= number_format($c['total'], 0, ',', ' ') ?> F
                            </div>
                            <span
                                class="badge badge-<?= match ($c['statut']) { 'paye' => 'success', 'annule' => 'error', 'en_cours' => 'warning', default => 'info'} ?>">
                                <?= ucfirst(str_replace('_', ' ', $c['statut'])) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
