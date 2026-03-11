<?php $pageTitle = 'Prise de Rendez-vous'; ?>
<div class="row" style="display:flex; gap: 20px; align-items: flex-start;">

    <!-- Formulaire d'ajout rapide de RDV (Caissier) -->
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-calendar-plus"></i> Nouveau Rendez-vous</h2>
        </div>
        <div class="card-body">
            <form action="<?= BASE_URL ?>rendez-vous/create" method="POST">

                <div class="form-group">
                    <label class="form-label">Client <span class="required">*</span></label>
                    <select name="client_id" class="form-control" required>
                        <option value="">Sélectionner un client...</option>
                        <?php foreach ($clients as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['nom'] . ' ' . ($c['prenom'] ?? '') . ' - ' . $c['telephone']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date et Heure <span class="required">*</span></label>
                        <input type="datetime-local" name="date_rdv" class="form-control" required
                            min="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Véhicule existant (Optionnel)</label>
                        <select name="vehicule_id" class="form-control">
                            <option value="">Aucun/À définir sur place</option>
                            <!-- Idéalement chargé en AJAX selon le client, mais basique pour l'instant -->
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Notes ou Services Souhaités</label>
                    <textarea name="notes" class="form-control"
                        placeholder="Demandes spéciales du client..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content:center;"><i
                        class="fa-solid fa-save"></i> Enregistrer le RDV</button>
            </form>
        </div>
    </div>

    <!-- Liste des futurs RDV -->
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-clock"></i> Rendez-vous à venir</h2>
            <a href="<?= BASE_URL ?>commandes/planning" class="btn btn-ghost btn-sm">Voir Planning</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php if (empty($rdvs)): ?>
                <div style="padding: 30px; text-align: center; color: var(--text-muted);">
                    <p>Aucun rendez-vous futur planifié.</p>
                </div>
            <?php else: ?>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <?php foreach ($rdvs as $rdv): ?>
                        <li
                            style="padding: 15px 20px; border-bottom: 1px solid var(--border); display: flex; align-items:center; gap: 15px;">
                            <div
                                style="background: var(--dark-3); padding: 10px; border-radius: 8px; text-align:center; min-width: 65px;">
                                <div
                                    style="font-size: 0.7rem; color: var(--text-muted); text-transform:uppercase; font-weight:bold;">
                                    <?= date('M', strtotime($rdv['date_rdv'])) ?>
                                </div>
                                <div style="font-size: 1.4rem; font-weight: 800; color: var(--orange); line-height: 1;">
                                    <?= date('d', strtotime($rdv['date_rdv'])) ?>
                                </div>
                            </div>
                            <div style="flex:1;">
                                <h4 style="margin:0; font-size: 0.95rem; color: var(--white);">
                                    <?= htmlspecialchars($rdv['client_nom']) ?>
                                    <span
                                        style="font-size: 0.7rem; color:var(--text-muted); font-weight:normal; margin-left:5px;">(
                                        <?= htmlspecialchars($rdv['telephone']) ?>)
                                    </span>
                                </h4>
                                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">
                                    <i class="fa-regular fa-clock"></i>
                                    <?= date('H:i', strtotime($rdv['date_rdv'])) ?> •
                                    <span class="badge badge-<?= $rdv['source'] === 'en_ligne' ? 'info' : 'muted' ?>"
                                        style="font-size: 0.6rem; padding: 1px 6px;">
                                        <?= $rdv['source'] === 'en_ligne' ? 'Portail Web' : 'Sur place' ?>
                                    </span>
                                </p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
