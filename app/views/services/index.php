<?php $pageTitle = 'Gestion des Services'; ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 class="section-heading">Services <span>& Prestations</span></h2>
        <p style="color:var(--text-muted);font-size:0.875rem">Catalogue des prestations AutoWash CI</p>
    </div>
    <a href="<?= BASE_URL ?>services/create" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nouveau service
    </a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Catégorie</th>
                    <th>Durée</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($servicesTous)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:20px;color:var(--text-muted)">Aucun service défini
                        </td>
                    </tr>
                <?php else:
                    foreach ($servicesTous as $s): ?>
                        <tr>
                            <td><strong>
                                    <?= htmlspecialchars($s['nom']) ?>
                                </strong></td>
                            <td><span class="badge badge-info">
                                    <?= ucfirst($s['categorie']) ?>
                                </span></td>
                            <td style="color:var(--text-muted)"><i class="fa-solid fa-clock"></i>
                                <?= $s['duree_minutes'] ?> min
                            </td>
                            <td style="font-weight:700;color:var(--orange)">
                                <?= number_format($s['prix'], 0, ',', ' ') ?> F
                            </td>
                            <td>
                                <span class="badge badge-<?= $s['is_active'] ? 'success' : 'muted' ?>">
                                    <?= $s['is_active'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="<?= BASE_URL ?>services/edit?id=<?= $s['id'] ?>" class="btn btn-ghost btn-sm"
                                        title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
