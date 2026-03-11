<?php
$pageTitle = 'Détails du Lavage #' . $commande['id'];
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-list-check"></i> Lavage #
            <?= $commande['id'] ?>
        </h2>
        <a href="<?= BASE_URL ?>commandes" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i>
            Retour</a>
    </div>
    <div class="card-body">
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <h3>Informations Client</h3>
                <p><strong>Nom:</strong>
                    <?= htmlspecialchars($commande['client_nom'] ?? 'Client Inconnu') ?>
                </p>
                <p><strong>Téléphone:</strong>
                    <?= htmlspecialchars($commande['telephone'] ?? 'N/A') ?>
                </p>
            </div>
            <div>
                <h3>Informations Véhicule</h3>
                <p><strong>Marque:</strong>
                    <?= htmlspecialchars($commande['marque'] ?? 'N/A') ?>
                    <?= htmlspecialchars($commande['modele'] ?? '') ?>
                </p>
                <p><strong>Immatriculation:</strong>
                    <?= htmlspecialchars($commande['immatriculation'] ?? 'N/A') ?>
                </p>
            </div>
        </div>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border);">

        <h3>Détails de la Commande</h3>
        <p><strong>Date Création:</strong>
            <?= date('d/m/Y H:i', strtotime($commande['created_at'])) ?>
        </p>
        <p><strong>Statut:</strong>
            <span
                class="badge badge-<?= match ($commande['statut'] ?? '') { 'paye' => 'success', 'annule' => 'error', 'en_cours' => 'warning', default => 'info'} ?>">
                <?= ucfirst(str_replace('_', ' ', $commande['statut'] ?? 'en attente')) ?>
            </span>
        </p>
        <p><strong>Total:</strong> <span style="font-size: 1.5rem; font-weight: 800; color: var(--orange);">
                <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA
            </span></p>

        <?php if (!empty($commande['services_noms'])): ?>
            <div style="margin-top:20px; padding:15px; background:var(--dark-3); border-radius:10px;">
                <h4 style="margin-top:0"><i class="fa-solid fa-spray-can-sparkles"></i> Services Inclus</h4>
                <p style="margin-bottom:0">
                    <?= htmlspecialchars($commande['services_noms']) ?>
                </p>
            </div>
        <?php endif; ?>

        <div style="margin-top: 30px; display:flex; gap: 15px;">
            <?php if ($commande['statut'] !== 'paye' && $commande['statut'] !== 'annule'): ?>
                <a href="<?= BASE_URL ?>paiements/create?commande_id=<?= $commande['id'] ?>" class="btn btn-success"><i
                        class="fa-solid fa-money-bill-wave"></i> Payer maintenant</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>commandes/ticket?id=<?= $commande['id'] ?>" class="btn btn-primary"
                target="_blank"><i class="fa-solid fa-print"></i> Imprimer Ticket</a>
        </div>
    </div>
</div>
