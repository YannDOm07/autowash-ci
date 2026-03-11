<?php $pageTitle = 'Tableau de bord'; ?>
<style>
    .dashboard-welcome {
        background: linear-gradient(135deg, rgba(255, 107, 0, 0.08), rgba(0, 154, 68, 0.05));
        border: 1px solid rgba(255, 107, 0, 0.15);
        border-radius: var(--radius-lg);
        padding: 22px 28px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .welcome-emoji {
        font-size: 2.5rem;
    }

    .welcome-text h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--white);
    }

    .welcome-text p {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .welcome-right {
        margin-left: auto;
        text-align: right;
    }

    .welcome-date {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .welcome-time {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--orange);
        font-family: 'Outfit', monospace;
    }

    .caisse-banner {
        padding: 14px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: space-between;
    }

    .planning-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 10px;
        background: var(--dark-3);
        margin-bottom: 8px;
        transition: var(--transition);
    }

    .planning-item:hover {
        background: var(--dark-4);
    }

    .planning-time {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--orange);
        min-width: 50px;
    }

    .planning-info {
        flex: 1;
    }

    .planning-client {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--white);
    }

    .planning-details {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .planning-status {
        flex-shrink: 0;
    }

    .top-client-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
    }

    .top-client-item:last-child {
        border-bottom: none;
    }

    .top-rank {
        font-size: 1.2rem;
        width: 30px;
        text-align: center;
    }

    .top-name {
        flex: 1;
    }

    .top-name strong {
        font-size: 0.875rem;
        color: var(--white);
        display: block;
    }

    .top-name span {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .top-pts {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--gold);
    }
</style>

<?php
$user = Auth::getUser();
$caStatus = $statsJour['ca_jour'] ?? 0;
$pctOrange = $statsPaiements['total_ca'] > 0
    ? round(($statsPaiements['total_orange'] ?? 0) / $statsPaiements['total_ca'] * 100)
    : 0;
?>

<!-- Welcome Banner -->
<div class="dashboard-welcome animate-fade">
    <div class="welcome-emoji">🚗</div>
    <div class="welcome-text">
        <h2>Bonjour,
            <?= htmlspecialchars(explode(' ', $user['nom'] ?? 'Utilisateur')[0]) ?> !
        </h2>
        <p>Voici le résumé de votre journée AutoWash CI</p>
    </div>
    <div class="welcome-right">
        <div class="welcome-date">
            <?= strftime_ci(date('Y-m-d')) ?>
        </div>
        <div class="welcome-time" id="clock">
            <?= date('H:i') ?>
        </div>
    </div>
</div>

<?php if ($caisseOuverte): ?>
    <div class="caisse-banner" style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.25)">
        <span style="color:var(--success)"><i class="fa-solid fa-cash-register"></i> Caisse ouverte</span>
        <span style="font-size:0.85rem;color:var(--text-muted)">Fond :
            <?= number_format($caisseOuverte['fond_ouverture'], 0, ',', ' ') ?> FCFA
        </span>
        <form method="POST" action="<?= BASE_URL ?>caisse/fermer" style="margin:0">
            <input type="hidden" name="session_id" value="<?= $caisseOuverte['id'] ?>">
            <button class="btn btn-danger btn-sm" onclick="return confirm('Fermer la caisse ?')">
                <i class="fa-solid fa-door-closed"></i> Fermer la caisse
            </button>
        </form>
    </div>
<?php else: ?>
    <div class="caisse-banner" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2)">
        <span style="color:var(--error)"><i class="fa-solid fa-exclamation-triangle"></i> Caisse non ouverte</span>
        <a href="<?= BASE_URL ?>caisse/ouvrir" class="btn btn-success btn-sm">
            <i class="fa-solid fa-cash-register"></i> Ouvrir la caisse
        </a>
    </div>
<?php endif; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card orange animate-fade">
        <div class="stat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
        <div class="stat-value">
            <?= number_format($caStatus ?? 0, 0, ',', ' ') ?>
        </div>
        <div class="stat-label">CA du jour (FCFA)</div>
        <div class="stat-sub"><i class="fa-solid fa-mobile"></i> Orange:
            <?= $pctOrange ?>%
        </div>
    </div>
    <div class="stat-card green animate-fade">
        <div class="stat-icon"><i class="fa-solid fa-list-check"></i></div>
        <div class="stat-value">
            <?= $statsJour['total_commandes'] ?? 0 ?>
        </div>
        <div class="stat-label">Commandes aujourd'hui</div>
        <div class="stat-sub">
            <?= $statsJour['en_cours'] ?? 0 ?> en cours ·
            <?= $statsJour['urgents'] ?? 0 ?> urgentes
        </div>
    </div>
    <div class="stat-card blue animate-fade">
        <div class="stat-icon"><i class="fa-solid fa-calendar"></i></div>
        <div class="stat-value">
            <?= count($planningJour) ?>
        </div>
        <div class="stat-label">RDV planifiés</div>
        <div class="stat-sub">Planning du jour</div>
    </div>
    <div class="stat-card gold animate-fade">
        <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
        <div class="stat-value">
            <?= $topClients[0]['points'] ?? 0 ?>
        </div>
        <div class="stat-label">Top points fidélité</div>
        <div class="stat-sub">
            <?= htmlspecialchars($topClients[0]['nom'] ?? '—') ?>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Commandes récentes -->
    <div class="card animate-fade">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Commandes récentes</div>
            <a href="<?= BASE_URL ?>commandes" class="btn btn-ghost btn-sm">Voir tout</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Services</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($commandesRecentes)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:28px">
                                <i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>
                                Aucune commande
                            </td>
                        </tr>
                    <?php else:
                        foreach ($commandesRecentes as $c): ?>
                            <tr>
                                <td><span style="color:var(--text-muted)">#
                                        <?= $c['id'] ?>
                                    </span></td>
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($c['client_nom']) ?>
                                    </strong><br>
                                    <small style="color:var(--text-muted)">
                                        <?= htmlspecialchars($c['marque']) ?> •
                                        <?= htmlspecialchars($c['immatriculation'] ?? '') ?>
                                    </small>
                                </td>
                                <td style="font-size:0.78rem;color:var(--text-muted)">
                                    <?= htmlspecialchars(mb_strimwidth($c['services_noms'] ?? '', 0, 30, '…')) ?>
                                </td>
                                <td style="font-weight:700;color:var(--orange)">
                                    <?= number_format($c['total'], 0, ',', ' ') ?> F
                                </td>
                                <td>
                                    <?php $s = $c['statut'];
                                    $badge = match ($s) {
                                        'paye' => 'success',
                                        'en_cours' => 'warning',
                                        'en_attente' => 'info',
                                        'annule' => 'error',
                                        default => 'muted'
                                    };
                                    $labels = ['paye' => 'Payé', 'en_cours' => 'En cours', 'en_attente' => 'En attente', 'annule' => 'Annulé', 'termine' => 'Terminé'];
                                    ?>
                                    <span class="badge badge-<?= $badge ?>">
                                        <?= $labels[$s] ?? $s ?>
                                    </span>
                                </td>
                                <td><a href="<?= BASE_URL ?>commandes/show?id=<?= $c['id'] ?>" class="btn btn-ghost btn-sm"><i
                                            class="fa-solid fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sidebar dashboard -->
    <div>
        <!-- Planning du jour -->
        <div class="card animate-fade" style="margin-bottom:20px">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-calendar-day"></i> Planning du jour</div>
                <a href="<?= BASE_URL ?>commandes/planning" class="btn btn-ghost btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                <?php if (empty($planningJour)): ?>
                    <p style="text-align:center;color:var(--text-muted);font-size:0.85rem">
                        <i class="fa-solid fa-coffee"></i> Journée calme pour l'instant
                    </p>
                <?php else:
                    foreach (array_slice($planningJour, 0, 5) as $p): ?>
                        <div class="planning-item">
                            <span class="planning-time">
                                <?= $p['date_rdv'] ? date('H:i', strtotime($p['date_rdv'])) : '⚡' ?>
                            </span>
                            <div class="planning-info">
                                <div class="planning-client">
                                    <?= htmlspecialchars($p['client_nom']) ?>
                                </div>
                                <div class="planning-details">
                                    <?= htmlspecialchars($p['marque']) ?> •
                                    <?= htmlspecialchars($p['services_noms'] ?? '') ?>
                                </div>
                            </div>
                            <span class="planning-status">
                                <span class="badge badge-<?= $p['type_commande'] === 'urgent' ? 'warning' : 'info' ?>">
                                    <?= $p['type_commande'] === 'urgent' ? '⚡ Urgent' : '📅 RDV' ?>
                                </span>
                            </span>
                        </div>
                    <?php endforeach; endif; ?>
                <a href="<?= BASE_URL ?>commandes/create" class="btn btn-primary"
                    style="width:100%;margin-top:12px;justify-content:center">
                    <i class="fa-solid fa-plus"></i> Nouveau lavage
                </a>
            </div>
        </div>

        <!-- Top clients fidélité -->
        <div class="card animate-fade">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-trophy"></i> Top Fidélité</div>
                <a href="<?= BASE_URL ?>fidelite" class="btn btn-ghost btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                <?php $ranks = ['🥇', '🥈', '🥉', '4️⃣', '5️⃣'];
                foreach (array_slice($topClients, 0, 5) as $i => $tc): ?>
                    <div class="top-client-item">
                        <span class="top-rank">
                            <?= $ranks[$i] ?? ($i + 1) ?>
                        </span>
                        <div class="top-name">
                            <strong>
                                <?= htmlspecialchars($tc['nom'] . ' ' . ($tc['prenom'] ?? '')) ?>
                            </strong>
                            <span>
                                <?= $tc['nb_commandes'] ?? 0 ?> commandes
                            </span>
                        </div>
                        <div>
                            <span class="badge badge-<?= $tc['niveau_fidelite'] ?>">
                                <?= ucfirst($tc['niveau_fidelite']) ?>
                            </span>
                            <div class="top-pts">
                                <?= $tc['points'] ?> pts
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Horloge live
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent =
            String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ':' + String(now.getSeconds()).padStart(2, '0');
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
<?php
// Helper date CI
function strftime_ci(string $date): string
{
    $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    $mois = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    $ts = strtotime($date);
    return $jours[date('w', $ts)] . ' ' . date('d', $ts) . ' ' . $mois[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}
?>

