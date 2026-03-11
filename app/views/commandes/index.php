<?php $pageTitle = 'Gestion des Lavages'; ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-list-check"></i> Commandes et Lavages</h2>
        <a href="<?= BASE_URL ?>commandes/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i></a>
    </div>

    <div style="padding: 15px 22px; border-bottom: 1px solid var(--border); background: var(--dark-3);">
        <form method="GET" action="<?= BASE_URL ?>commandes" class="form-row">
            <div>
                <label class="form-label" style="font-size: 0.75rem;">Date</label>
                <input type="date" name="date" class="form-control"
                    value="<?= htmlspecialchars($filters['date'] ?? '') ?>">
            </div>
            <div>
                <label class="form-label" style="font-size: 0.75rem;">Statut</label>
                <select name="statut" class="form-control">
                    <option value="">Tous les statuts</option>
                    <option value="paye" <?= ($filters['statut'] ?? '') === 'paye' ? 'selected' : '' ?>>Payé</option>
                    <option value="en_cours" <?= ($filters['statut'] ?? '') === 'en_cours' ? 'selected' : '' ?>>En cours
                    </option>
                    <option value="en_attente" <?= ($filters['statut'] ?? '') === 'en_attente' ? 'selected' : '' ?>>En
                        attente</option>
                </select>
            </div>
            <div style="display:flex; align-items:flex-end;">
                <button type="submit" class="btn btn-ghost"
                    style="width: 100%; justify-content:center;">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Date & Heure</th>
                    <th>Client / Véhicule</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($commandes)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 30px; color:var(--text-muted);">
                            <i class="fa-solid fa-folder-open"
                                style="font-size:2rem; margin-bottom:10px; display:block;"></i>
                            Aucune commande trouvée.
                        </td>
                    </tr>
                <?php else:
                    foreach ($commandes as $c): ?>
                        <tr>
                            <td style="color:var(--text-muted);">#
                                <?= $c['id'] ?>
                            </td>
                            <td>
                                <strong>
                                    <?= date('d/m/Y', strtotime($c['created_at'])) ?>
                                </strong><br>
                                <span style="font-size:0.75rem; color:var(--text-muted);">
                                    <?= date('H:i', strtotime($c['created_at'])) ?>
                                </span>
                            </td>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($c['client_nom']) ?>
                                </strong><br>
                                <span style="font-size:0.75rem; color:var(--text-muted);">
                                    <?= htmlspecialchars($c['marque'] ?? '') ?>
                                    <?= !empty($c['immatriculation']) ? '• ' . htmlspecialchars($c['immatriculation']) : '' ?>
                                </span>
                            </td>
                            <td style="font-weight:bold; color:var(--orange);">
                                <?= number_format($c['total'], 0, ',', ' ') ?> F
                            </td>
                            <td>
                                <?php
                                $s = $c['statut'];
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
                            <td>
                                <a href="<?= BASE_URL ?>commandes/show?id=<?= $c['id'] ?>" class="btn btn-ghost btn-sm"
                                    title="Voir détails"><i class="fa-solid fa-eye"></i></a>
                                <?php if ($s !== 'paye' && $s !== 'annule'): ?>
                                    <a href="<?= BASE_URL ?>paiements/create?commande_id=<?= $c['id'] ?>"
                                        class="btn btn-success btn-sm" title="Payer"><i class="fa-solid fa-money-bill-wave"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
