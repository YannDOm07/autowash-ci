<?php $pageTitle = 'Fiche Client'; ?>
<?php
$fideliteModel = new Fidelite();
$badgeClass = $fideliteModel->getBadgeClass($client['niveau_fidelite']);
$pctPourSuivant = $client['niveau_fidelite'] !== 'gold'
    ? min(100, round(($client['points'] / (
        $client['niveau_fidelite'] === 'bronze' ? SILVER_THRESHOLD : GOLD_THRESHOLD
    )) * 100))
    : 100;
?>
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
    <a href="<?= BASE_URL ?>clients" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
    <h2 class="section-heading" style="margin:0">Fiche <span>Client</span></h2>
    <div class="btn-group" style="margin-left:auto">
        <a href="<?= BASE_URL ?>commandes/create?client_id=<?= $client['id'] ?>" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-spray-can-sparkles"></i> Nouveau lavage
        </a>
        <a href="<?= BASE_URL ?>clients/edit?id=<?= $client['id'] ?>" class="btn btn-ghost btn-sm">
            <i class="fa-solid fa-pen"></i> Modifier
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <!-- Info client -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-user"></i> Informations</div>
        </div>
        <div class="card-body">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                <div
                    style="width:60px;height:60px;background:linear-gradient(135deg,var(--orange),var(--green));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700">
                    <?= strtoupper(substr($client['nom'], 0, 1)) ?>
                </div>
                <div>
                    <div style="font-size:1.2rem;font-weight:700;color:var(--white)">
                        <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?>
                    </div>
                    <div style="color:var(--text-muted);font-size:0.85rem">
                        <?= htmlspecialchars($client['email'] ?? 'Pas d\'email') ?>
                    </div>
                </div>
            </div>
            <div class="form-group"
                style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                <span style="color:var(--text-muted)"><i class="fa-solid fa-phone"></i> Téléphone</span>
                <strong>
                    <?= htmlspecialchars($client['telephone']) ?>
                </strong>
            </div>
            <div class="form-group"
                style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                <span style="color:var(--text-muted)"><i class="fa-solid fa-car"></i> Véhicules</span>
                <strong>
                    <?= count($client['vehicules']) ?>
                </strong>
            </div>
            <div class="form-group"
                style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                <span style="color:var(--text-muted)"><i class="fa-solid fa-calendar"></i> Client depuis</span>
                <strong>
                    <?= date('d/m/Y', strtotime($client['created_at'])) ?>
                </strong>
            </div>

            <!-- Fidélité -->
            <div style="margin-top:16px;padding:16px;background:var(--dark-3);border-radius:12px">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
                    <span style="font-weight:700;color:var(--white)"><i class="fa-solid fa-star"
                            style="color:var(--gold)"></i> Fidélité</span>
                    <span class="badge badge-<?= $client['niveau_fidelite'] ?>">
                        <?= match ($client['niveau_fidelite']) { 'gold' => '🥇 Gold', 'silver' => '🥈 Silver', default => '🥉 Bronze'} ?>
                    </span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill <?= $client['niveau_fidelite'] ?>" style="width:<?= $pctPourSuivant ?>%">
                    </div>
                </div>
                <div
                    style="display:flex;justify-content:space-between;font-size:0.78rem;color:var(--text-muted);margin-top:6px">
                    <span><strong style="color:var(--gold)">
                            <?= $client['points'] ?> pts
                        </strong></span>
                    <?php if ($ptsNext): ?>
                        <span>Plus que <strong>
                                <?= $ptsNext ?> pts
                            </strong> pour le niveau suivant</span>
                    <?php else: ?>
                        <span>🏆 Niveau maximum atteint !</span>
                    <?php endif; ?>
                </div>
                <p style="font-size:0.78rem;color:var(--orange);margin-top:8px">✨
                    <?= htmlspecialchars($niveauInfo['reward']) ?>
                </p>
            </div>

            <!-- Échange de points -->
            <?php if ($client['points'] >= 100): ?>
                <div style="margin-top:12px">
                    <button onclick="document.getElementById('echangeForm').style.display='block'"
                        class="btn btn-ghost btn-sm" style="width:100%">
                        <i class="fa-solid fa-gift"></i> Échanger des points
                    </button>
                    <div id="echangeForm" style="display:none;margin-top:10px">
                        <form method="POST" action="<?= BASE_URL ?>fidelite/echanger">
                            <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
                            <div class="form-row" style="gap:8px">
                                <input type="number" name="points" placeholder="Points" min="100"
                                    max="<?= $client['points'] ?>" class="form-control form-control-sm" required>
                                <input type="text" name="description" placeholder="Description"
                                    class="form-control form-control-sm" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-sm" style="margin-top:8px;width:100%">Confirmer
                                l'échange</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Véhicules -->
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-car"></i> Véhicules (
                    <?= count($client['vehicules']) ?>)
                </div>
                <a href="<?= BASE_URL ?>vehicules/create?client_id=<?= $client['id'] ?>" class="btn btn-ghost btn-sm">
                    <i class="fa-solid fa-plus"></i> Ajouter
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($client['vehicules'])): ?>
                    <p style="text-align:center;color:var(--text-muted);font-size:0.85rem">Aucun véhicule enregistré</p>
                <?php else:
                    foreach ($client['vehicules'] as $v): ?>
                        <div
                            style="display:flex;align-items:center;gap:12px;padding:10px;background:var(--dark-3);border-radius:10px;margin-bottom:8px">
                            <span style="font-size:1.5rem">
                                <?= match ($v['type_vehicule']) { 'suv' => '🚙', 'pickup' => '🛻', 'moto' => '🏍️', 'camion' => '🚛', default => '🚗'} ?>
                            </span>
                            <div style="flex:1">
                                <strong style="color:var(--white)">
                                    <?= htmlspecialchars($v['marque'] . ' ' . ($v['modele'] ?? '')) ?>
                                </strong><br>
                                <small style="color:var(--text-muted)">
                                    <?= htmlspecialchars($v['immatriculation'] ?? 'Sans plaque') ?> •
                                    <?= htmlspecialchars($v['couleur'] ?? '') ?>
                                </small>
                            </div>
                            <div style="display:flex;gap:4px">
                                <a href="<?= BASE_URL ?>commandes/create?client_id=<?= $client['id'] ?>&vehicule_id=<?= $v['id'] ?>"
                                    class="btn btn-primary btn-sm" title="Laver ce véhicule">⚡</a>
                                <a href="<?= BASE_URL ?>vehicules/edit?id=<?= $v['id'] ?>" class="btn btn-ghost btn-sm"><i
                                        class="fa-solid fa-pen fa-xs"></i></a>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
            </div>
        </div>

        <!-- Historique commandes -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Dernières commandes</div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Services</th>
                            <th>Total</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($client['commandes'])): ?>
                            <tr>
                                <td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px">Aucune
                                    commande</td>
                            </tr>
                        <?php else:
                            foreach ($client['commandes'] as $co): ?>
                                <tr>
                                    <td style="font-size:0.8rem;color:var(--text-muted)">
                                        <?= date('d/m/Y', strtotime($co['created_at'])) ?>
                                    </td>
                                    <td style="font-size:0.78rem">
                                        <?= htmlspecialchars(mb_strimwidth($co['services_noms'] ?? '—', 0, 28, '…')) ?>
                                    </td>
                                    <td style="font-weight:700;color:var(--orange)">
                                        <?= number_format($co['total'], 0, ',', ' ') ?>F
                                    </td>
                                    <td><span
                                            class="badge badge-<?= match ($co['statut']) { 'paye' => 'success', 'annule' => 'error', 'en_cours' => 'warning', default => 'info'} ?>">
                                            <?= ucfirst(str_replace('_', ' ', $co['statut'])) ?>
                                        </span></td>
                                </tr>
                            <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
