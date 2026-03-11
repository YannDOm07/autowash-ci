<?php $pageTitle = 'Planning du ' . date('d/m/Y', strtotime($date)); ?>
<div class="card">
    <div class="card-header" style="justify-content: space-between;">
        <h2 class="card-title"><i class="fa-solid fa-calendar-day"></i> Planning du Jour</h2>
        <form method="GET" action="<?= BASE_URL ?>commandes/planning" style="display:flex; gap: 10px; margin: 0;">
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>"
                onchange="this.form.submit()" style="padding: 4px 10px;">
            <a href="<?= BASE_URL ?>commandes/planning" class="btn btn-ghost btn-sm"><i
                    class="fa-solid fa-rotate-right"></i> Aujourd'hui</a>
        </form>
    </div>

    <div class="card-body">
        <?php if (empty($items)): ?>
            <div
                style="text-align:center; padding: 40px; color:var(--text-muted); background: var(--dark-3); border-radius: 10px;">
                <i class="fa-solid fa-mug-hot"
                    style="font-size: 3rem; margin-bottom: 15px; display:block; color:var(--orange);"></i>
                <p>Aucun rendez-vous ou lavage prévu pour cette date.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <?php foreach ($items as $item): ?>
                    <div
                        style="display:flex; align-items:center; background: var(--dark-3); padding: 15px; border-radius: 10px; border-left: 4px solid <?= $item['type_commande'] === 'urgent' ? 'var(--warning)' : 'var(--info)' ?>;">
                        <div style="min-width: 80px; font-weight: 800; font-size: 1.2rem; color: var(--text);">
                            <?= $item['date_rdv'] ? date('H:i', strtotime($item['date_rdv'])) : '---' ?>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="margin: 0; color: var(--white); font-size: 1rem;">
                                <?= htmlspecialchars($item['client_nom']) ?>
                            </h4>
                            <p style="margin: 0; font-size: 0.8rem; color: var(--text-muted);">
                                <?= htmlspecialchars($item['marque'] ?? '') ?>
                                <?= !empty($item['immatriculation']) ? '(' . htmlspecialchars($item['immatriculation']) . ')' : '' ?>
                                <br>
                                Services :
                                <?= htmlspecialchars($item['services_noms'] ?? 'Non spécifiés') ?>
                            </p>
                        </div>
                        <div style="text-align:right;">
                            <span
                                class="badge badge-<?= $item['statut'] === 'paye' ? 'success' : ($item['statut'] === 'en_cours' ? 'warning' : 'info') ?>">
                                <?= ucfirst(str_replace('_', ' ', $item['statut'])) ?>
                            </span><br>
                            <?php if (isset($item['id'])): ?>
                                <a href="<?= BASE_URL ?>commandes/show?id=<?= $item['id'] ?>" class="btn btn-ghost btn-sm"
                                    style="margin-top: 5px;"><i class="fa-solid fa-arrow-right"></i> Détails</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
