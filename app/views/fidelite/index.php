<?php $pageTitle = 'Programme Fidélité'; ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 class="section-heading">Programme <span>Fidélité</span></h2>
        <p style="color:var(--text-muted);font-size:0.875rem">Gestion des points et récompenses clients</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:30px">
    <!-- Niveaux explications -->
    <div class="card animate-fade" style="border-top:4px solid #cd7f32">
        <div class="card-body" style="text-align:center">
            <div style="font-size:3rem;margin-bottom:10px">🥉</div>
            <h3 style="font-family:'Outfit',sans-serif;color:white;margin-bottom:6px">Niveau Bronze</h3>
            <p style="color:var(--orange);font-weight:700;font-size:1.1rem">0 à 250 points</p>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-top:10px">Un lavage simple offert tous les 100
                points</p>
        </div>
    </div>

    <div class="card animate-fade" style="border-top:4px solid silver">
        <div class="card-body" style="text-align:center">
            <div style="font-size:3rem;margin-bottom:10px">🥈</div>
            <h3 style="font-family:'Outfit',sans-serif;color:white;margin-bottom:6px">Niveau Silver</h3>
            <p style="color:var(--orange);font-weight:700;font-size:1.1rem">250 à 500 points</p>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-top:10px">Un lavage complet offert + parfum
                d'intérieur</p>
        </div>
    </div>

    <div class="card animate-fade" style="border-top:4px solid var(--gold)">
        <div class="card-body" style="text-align:center">
            <div style="font-size:3rem;margin-bottom:10px">🥇</div>
            <h3 style="font-family:'Outfit',sans-serif;color:white;margin-bottom:6px">Niveau Gold</h3>
            <p style="color:var(--orange);font-weight:700;font-size:1.1rem">500+ points</p>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-top:10px">Lavage complet + Polissage offert une
                fois par an</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-trophy"></i> Top 30 Clients Fidèles</div>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Niveau</th>
                    <th>Points</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topClients as $i => $c): ?>
                    <tr>
                        <td><strong
                                style="color:var(--text-muted);font-size:1.2rem;width:30px;display:inline-block;text-align:center">
                                <?= ['🥇', '🥈', '🥉'][$i] ?? '#' . ($i + 1) ?>
                            </strong></td>
                        <td>
                            <strong>
                                <?= htmlspecialchars($c['nom'] . ' ' . ($c['prenom'] ?? '')) ?>
                            </strong><br>
                            <small style="color:var(--text-muted)">
                                <?= $c['nb_commandes'] ?> commandes enregistrées
                            </small>
                        </td>
                        <td style="font-family:monospace">
                            <?= htmlspecialchars($c['telephone']) ?>
                        </td>
                        <td>
                            <span class="badge badge-<?= $c['niveau_fidelite'] ?>">
                                <?= ucfirst($c['niveau_fidelite']) ?>
                            </span>
                        </td>
                        <td style="font-weight:800;color:var(--gold);font-size:1.1rem">
                            <?= $c['points'] ?>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>clients/show?id=<?= $c['id'] ?>" class="btn btn-ghost btn-sm">
                                <i class="fa-solid fa-eye"></i> Fiche client
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($topClients)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:20px;color:var(--text-muted)">Aucun client
                            enregistré pour l'instant</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
