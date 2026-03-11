<?php $pageTitle = 'Gestion Clients'; ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 class="section-heading">Clients <span>(
                <?= count($clients) ?>)
            </span></h2>
        <p style="color:var(--text-muted);font-size:0.875rem">Gérez votre base clientèle</p>
    </div>
    <a href="<?= BASE_URL ?>clients/create" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Nouveau client
    </a>
</div>

<!-- Search -->
<form method="GET" action="<?= BASE_URL ?>clients" style="margin-bottom:20px">
    <div class="search-bar" style="max-width:400px">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="q" placeholder="Rechercher par nom ou téléphone…"
            value="<?= htmlspecialchars($search) ?>">
        <?php if ($search): ?>
            <a href="<?= BASE_URL ?>clients" style="color:var(--text-muted);font-size:0.8rem">✕</a>
        <?php endif; ?>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Fidélité</th>
                    <th>Points</th>
                    <th>Véhicules</th>
                    <th>Commandes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($clients)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">
                            <i class="fa-solid fa-users-slash" style="font-size:2rem;display:block;margin-bottom:10px"></i>
                            Aucun client trouvé
                            <?= $search ? ' pour "' . htmlspecialchars($search) . '"' : '' ?>
                        </td>
                    </tr>
                <?php else:
                    foreach ($clients as $c): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div
                                        style="width:36px;height:36px;background:linear-gradient(135deg,var(--orange),var(--green));border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;flex-shrink:0">
                                        <?= strtoupper(substr($c['nom'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <strong>
                                            <?= htmlspecialchars($c['nom'] . ' ' . ($c['prenom'] ?? '')) ?>
                                        </strong><br>
                                        <small style="color:var(--text-muted)">
                                            <?= htmlspecialchars($c['email'] ?? '—') ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td><span style="font-family:monospace;font-size:0.85rem">
                                    <?= htmlspecialchars($c['telephone']) ?>
                                </span></td>
                            <td><span class="badge badge-<?= $c['niveau_fidelite'] ?>">
                                    <?= match ($c['niveau_fidelite']) { 'gold' => '🥇 Gold', 'silver' => '🥈 Silver', default => '🥉 Bronze'} ?>
                                </span></td>
                            <td><span style="font-weight:700;color:var(--gold)">
                                    <?= $c['points'] ?> pts
                                </span></td>
                            <td><span style="color:var(--text-muted)">
                                    <?= $c['nb_vehicules'] ?> 🚗
                                </span></td>
                            <td><span style="color:var(--text-muted)">
                                    <?= $c['nb_commandes'] ?>
                                </span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="<?= BASE_URL ?>clients/show?id=<?= $c['id'] ?>" class="btn btn-ghost btn-sm"
                                        title="Voir" id="view-client-<?= $c['id'] ?>"><i class="fa-solid fa-eye"></i></a>
                                    <a href="<?= BASE_URL ?>commandes/create?client_id=<?= $c['id'] ?>"
                                        class="btn btn-primary btn-sm" title="Nouveau lavage">
                                        <i class="fa-solid fa-spray-can-sparkles"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>clients/edit?id=<?= $c['id'] ?>" class="btn btn-ghost btn-sm"
                                        title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                    <?php if (Auth::isAdmin()): ?>
                                        <form method="POST" action="<?= BASE_URL ?>clients/delete" style="margin:0">
                                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce client ?')"
                                                title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
