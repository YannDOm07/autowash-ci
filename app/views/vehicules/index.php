<?php $pageTitle = 'Gestion des Véhicules'; ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-car"></i> Liste Globale des Véhicules</h2>
        <a href="<?= BASE_URL ?>clients" class="btn btn-ghost btn-sm">Voir par Client</a>
    </div>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Marque & Modèle</th>
                    <th>Immatriculation</th>
                    <th>Couleur / Type</th>
                    <th>Propriétaire</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($vehicules)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 30px; color:var(--text-muted);">
                            <i class="fa-solid fa-folder-open" style="font-size:2rem; margin-bottom:10px; display:block;"></i>
                            Aucun véhicule enregistré dans la base de données.
                        </td>
                    </tr>
                <?php else: foreach($vehicules as $v): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($v['marque'] ?? 'Inconnue') ?></strong>
                            <span style="font-size:0.8rem; color:var(--text-muted); display:block;">
                                <?= !empty($v['modele']) ? htmlspecialchars($v['modele']) : 'Modèle non précisé' ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-muted" style="font-family: monospace; font-size: 0.9rem; letter-spacing: 1px;">
                                <?= !empty($v['immatriculation']) ? htmlspecialchars($v['immatriculation']) : 'SANS PLAQUE' ?>
                            </span>
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap: 8px;">
                                <?php if(!empty($v['couleur'])): ?>
                                    <span style="display:inline-block; width:15px; height:15px; border-radius:50%; background:<?= htmlspecialchars($v['couleur']) ?>; border:1px solid var(--border);"></span>
                                <?php endif; ?>
                                <span><?= ucfirst(htmlspecialchars($v['type_vehicule'] ?? 'autre')) ?></span>
                            </div>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>clients/show?id=<?= $v['client_id'] ?>" style="color:var(--primary); text-decoration:none; font-weight: 500;">
                                Client #<?= $v['client_id'] ?> <i class="fa-solid fa-external-link-alt" style="font-size:0.75rem; margin-left: 3px;"></i>
                            </a>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>vehicules/edit?id=<?= $v['id'] ?>" class="btn btn-ghost btn-sm" title="Modifier"><i class="fa-solid fa-edit"></i></a>
                            <form action="<?= BASE_URL ?>vehicules/delete" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce véhicule ?');">
                                <input type="hidden" name="id" value="<?= $v['id'] ?>">
                                <button type="submit" class="btn btn-error btn-sm" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
