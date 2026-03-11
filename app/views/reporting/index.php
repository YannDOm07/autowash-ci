<?php $pageTitle = 'Reporting & Tableau de Bord'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div style="margin-bottom:28px">
    <h2 class="section-heading">Reporting <span>Financier</span></h2>
    <p style="color:var(--text-muted);font-size:0.875rem">Analyse complète de votre activité</p>
</div>

<!-- Stats multi-période -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px">
    <?php
    $periods = [
        ['Aujourd\'hui', $statsJour, 'orange'],
        ['Cette semaine', $statsSemaine, 'green'],
        ['Ce mois', $statsMois, 'blue'],
        ['Cette année', $statsAnnee, 'gold'],
    ];
    foreach ($periods as [$label, $stats, $cls]):
        ?>
        <div class="stat-card <?= $cls ?> animate-fade">
            <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
            <div class="stat-value">
                <?= number_format($stats['total_ca'] ?? 0, 0, ',', ' ') ?>
            </div>
            <div class="stat-label">CA
                <?= $label ?> (FCFA)
            </div>
            <div class="stat-sub">
                <?= $stats['nb_transactions'] ?? 0 ?> transactions
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px">
    <!-- Graphique CA 30 jours -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-chart-area"></i> Chiffre d'affaires (30 derniers jours)</div>
        </div>
        <div class="card-body">
            <canvas id="caChart" height="200"></canvas>
        </div>
    </div>

    <!-- Répartition paiements -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-chart-pie"></i> Mode de paiement (mois)</div>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center">
            <canvas id="paiementChart" height="200" width="200"></canvas>
            <div style="margin-top:16px;width:100%">
                <?php
                $totalCA = $statsMois['total_ca'] ?? 1;
                $especes = $statsMois['total_especes'] ?? 0;
                $orange = $statsMois['total_orange'] ?? 0;
                $moov = $statsMois['total_moov'] ?? 0;
                ?>
                <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.8rem">
                    <span>🪙 Espèces</span><strong>
                        <?= number_format($especes, 0, ',', ' ') ?> F (
                        <?= $totalCA > 0 ? round($especes / $totalCA * 100) : 0 ?>%)
                    </strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.8rem">
                    <span>🔶 Orange Money</span><strong>
                        <?= number_format($orange, 0, ',', ' ') ?> F (
                        <?= $totalCA > 0 ? round($orange / $totalCA * 100) : 0 ?>%)
                    </strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.8rem">
                    <span>🟢 Moov Money</span><strong>
                        <?= number_format($moov, 0, ',', ' ') ?> F (
                        <?= $totalCA > 0 ? round($moov / $totalCA * 100) : 0 ?>%)
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
    <!-- Top 5 services -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-trophy"></i> Top 5 Services</div>
        </div>
        <div class="card-body">
            <?php foreach (array_slice($topServices, 0, 5) as $i => $s): ?>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                    <span style="font-size:1.2rem;width:30px;text-align:center">
                        <?= ['🥇', '🥈', '🥉', '4️⃣', '5️⃣'][$i] ?? ($i + 1) ?>
                    </span>
                    <div style="flex:1">
                        <div style="font-size:0.875rem;font-weight:600;color:var(--white)">
                            <?= htmlspecialchars($s['nom']) ?>
                        </div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">
                            <?= $s['nb_ventes'] ?> ventes
                        </div>
                    </div>
                    <span style="font-weight:700;color:var(--orange)">
                        <?= number_format($s['ca'], 0, ',', ' ') ?> F
                    </span>
                </div>
            <?php endforeach; ?>
            <?php if (empty($topServices)): ?>
                <p style="text-align:center;color:var(--text-muted);font-size:0.85rem">Aucune donnée</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top clients -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-crown"></i> Clients les plus fidèles</div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Pts</th>
                        <th>Dépenses</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($topClients, 0, 7) as $i => $c): ?>
                        <tr>
                            <td>
                                <?= $i + 1 ?>
                            </td>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($c['nom'] . ' ' . ($c['prenom'] ?? '')) ?>
                                </strong><br>
                                <span class="badge badge-<?= $c['niveau_fidelite'] ?>" style="font-size:0.65rem">
                                    <?= ucfirst($c['niveau_fidelite']) ?>
                                </span>
                            </td>
                            <td style="font-weight:700;color:var(--gold)">
                                <?= $c['points'] ?>
                            </td>
                            <td style="color:var(--orange)">
                                <?= number_format($c['total_depense'] ?? 0, 0, ',', ' ') ?> F
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Taux occupation RDV -->
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-calendar-check"></i> Taux d'occupation RDV (30 derniers jours)
        </div>
    </div>
    <div class="card-body">
        <?php $taux = $totalRdv > 0 ? round($rdvCompletes / $totalRdv * 100) : 0; ?>
        <div style="display:flex;align-items:center;gap:20px">
            <div style="text-align:center;min-width:100px">
                <div style="font-size:2.5rem;font-weight:800;color:var(--orange)">
                    <?= $taux ?>%
                </div>
                <div style="font-size:0.8rem;color:var(--text-muted)">Taux d'occupation</div>
            </div>
            <div style="flex:1">
                <div class="progress-bar" style="height:14px">
                    <div class="progress-fill" style="width:<?= $taux ?>%"></div>
                </div>
                <div
                    style="display:flex;justify-content:space-between;font-size:0.75rem;color:var(--text-muted);margin-top:6px">
                    <span>
                        <?= $rdvCompletes ?> RDV complétés
                    </span>
                    <span>
                        <?= $totalRdv ?> RDV total
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Graphique CA ligne
    const caData = <?= json_encode(array_column($caParJour, 'ca')) ?>;
    const caLabels = <?= json_encode(array_map(fn($r) => date('d/m', strtotime($r['date_calc'])), $caParJour)) ?>;

    new Chart(document.getElementById('caChart'), {
        type: 'line',
        data: {
            labels: caLabels.length ? caLabels : ['Aucune donnée'],
            datasets: [{
                label: 'CA (FCFA)',
                data: caData.length ? caData : [0],
                borderColor: '#FF6B00',
                backgroundColor: 'rgba(255,107,0,0.08)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#FF6B00',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { ticks: { color: '#94A3B8', callback: v => v.toLocaleString('fr-FR') + ' F' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                x: { ticks: { color: '#94A3B8' }, grid: { display: false } }
            }
        }
    });

    // Pie chart paiements
    new Chart(document.getElementById('paiementChart'), {
        type: 'doughnut',
        data: {
            labels: ['Espèces', 'Orange Money', 'Moov Money'],
            datasets: [{
                data: [<?= $especes ?>, <?= $orange ?>, <?= $moov ?>],
                backgroundColor: ['#FFD700', '#FF6B00', '#009A44'],
                borderColor: '#161921',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: false,
            plugins: { legend: { display: false } },
            cutout: '65%'
        }
    });
</script>
