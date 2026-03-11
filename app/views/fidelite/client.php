<?php $pageTitle = 'Fidélité de ' . htmlspecialchars($client['nom']); ?>
<div class="row" style="display:flex; gap: 20px; align-items: flex-start;">

    <!-- Profil Fidélité -->
    <div class="card" style="flex: 1;">
        <div class="card-header" style="flex-direction: column; align-items: flex-start; gap: 10px;">
            <div style="display:flex; justify-content: space-between; width:100%; align-items:center;">
                <h2 class="card-title"><i class="fa-solid fa-id-card"></i> Profil Fidélité</h2>
                <span class="badge badge-<?= $client['niveau_fidelite'] ?>"
                    style="font-size: 0.9rem; padding: 5px 15px;">
                    <?= strtoupper($client['niveau_fidelite']) ?>
                </span>
            </div>
            <div style="color: var(--text-muted); font-size: 0.9rem;">
                <strong>
                    <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?>
                </strong> •
                <?= htmlspecialchars($client['telephone']) ?>
            </div>
        </div>

        <div class="card-body">
            <div
                style="background: var(--dark-3); padding: 25px; border-radius: 12px; text-align:center; margin-bottom: 25px;">
                <div
                    style="font-size: 0.8rem; color: var(--text-muted); text-transform:uppercase; font-weight:bold; letter-spacing: 1px;">
                    Solde Actuel</div>
                <div style="font-size: 3.5rem; font-weight: 800; color: var(--orange); line-height: 1; margin: 10px 0;">
                    <?= number_format($client['points'], 0, ',', ' ') ?>
                </div>
                <div style="font-size: 1rem; color: var(--text); font-weight: 500;">Points AutoWash</div>

                <?php if ($ptsNext > 0): ?>
                    <div style="margin-top: 20px;">
                        <div style="display:flex; justify-content:space-between; font-size:0.75rem; margin-bottom:5px;">
                            <span style="color:var(--text-muted);">Progression vers
                                <?= strtoupper($niveauInfo['next_level'] ?? 'Gold') ?>
                            </span>
                            <span style="color:var(--white); font-weight:bold;">
                                <?= $client['points'] ?> /
                                <?= $client['points'] + $ptsNext ?>
                            </span>
                        </div>
                        <div style="height: 8px; background: var(--dark-2); border-radius: 4px; overflow:hidden;">
                            <div
                                style="width: <?= ($client['points'] / ($client['points'] + $ptsNext)) * 100 ?>%; height:100%; background: var(--gradient-primary); border-radius:4px;">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Formulaire d'échange -->
            <form action="<?= BASE_URL ?>fidelite/echanger" method="POST"
                style="border-top: 1px solid var(--border); padding-top: 20px;">
                <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
                <h4 style="margin-bottom: 15px; color:var(--white); font-size: 1rem;"><i class="fa-solid fa-gift"></i>
                    Utiliser des points</h4>

                <div class="form-group">
                    <label class="form-label">Nombre de points à déduire</label>
                    <input type="number" name="points" class="form-control" required min="1"
                        max="<?= $client['points'] ?>" placeholder="Ex: 500">
                </div>

                <div class="form-group">
                    <label class="form-label">Motif / Récompense</label>
                    <input type="text" name="description" class="form-control"
                        placeholder="Ex: Lavage gratuit (Promotion Gold)" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content:center;"
                    <?= $client['points'] <= 0 ? 'disabled' : '' ?>>
                    <i class="fa-solid fa-exchange-alt"></i> Valider l'échange
                </button>
            </form>
        </div>
    </div>

    <!-- Historique -->
    <div class="card" style="flex: 1.5;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-history"></i> Historique des Transactions</h2>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Points</th>
                            <th>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($historique)): ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding: 40px; color:var(--text-muted);">Aucun
                                    mouvement de points détecté.</td>
                            </tr>
                        <?php else:
                            foreach ($historique as $h): ?>
                                <tr>
                                    <td style="font-size:0.85rem;">
                                        <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $h['type'] === 'gain' ? 'success' : 'error' ?>"
                                            style="font-size: 0.65rem;">
                                            <?= $h['type'] === 'gain' ? 'GAIN' : 'UTILISATION' ?>
                                        </span>
                                    </td>
                                    <td style="font-weight:bold; color: <?= $h['type'] === 'gain' ? '#2ecc71' : '#e74c3c' ?>;">
                                        <?= $h['type'] === 'gain' ? '+' : '-' ?>
                                        <?= $h['points'] ?>
                                    </td>
                                    <td style="font-size:0.85rem; color: var(--text-muted);">
                                        <?= htmlspecialchars($h['description'] ?? 'Transaction standard') ?>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>