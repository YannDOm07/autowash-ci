<?php $pageTitle = 'Ticket de Caisse'; ?>
<style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>
<div class="no-print" style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
    <a href="<?= BASE_URL ?>commandes" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
    <h2 class="section-heading" style="margin:0">Ticket de <span>Caisse</span></h2>
    <button onclick="window.print()" class="btn btn-primary btn-sm" style="margin-left:auto">
        <i class="fa-solid fa-print"></i> Imprimer
    </button>
</div>

<div class="ticket-card" style="border:1px solid var(--border)">
    <div class="ticket-header">
        <div style="font-size:1.8rem;margin-bottom:4px">🚗</div>
        <h1 style="font-family:'Outfit',sans-serif;font-size:1.5rem;font-weight:800;margin:0">AutoWash CI</h1>
        <p style="font-size:0.8rem;opacity:0.85;margin-top:4px">Centre de Lavage Automobile · Abidjan</p>
        <p style="font-size:0.7rem;opacity:0.7">Tél: +225 07 00 00 00 00</p>
    </div>
    <div class="ticket-body" style="background:white">
        <div class="ticket-row">
            <span>N° Commande</span><strong>#
                <?= $commande['id'] ?>
            </strong>
        </div>
        <div class="ticket-row">
            <span>Date</span><span>
                <?= date('d/m/Y H:i', strtotime($commande['created_at'])) ?>
            </span>
        </div>
        <div class="ticket-row">
            <span>Caissier</span><span>
                <?= htmlspecialchars($commande['caissier_nom']) ?>
            </span>
        </div>
        <hr class="ticket-sep">
        <div class="ticket-row">
            <strong>Client</strong><span>
                <?= htmlspecialchars($commande['client_nom'] . ' ' . ($commande['client_prenom'] ?? '')) ?>
            </span>
        </div>
        <div class="ticket-row">
            <span>Tél</span><span>
                <?= htmlspecialchars($commande['client_tel']) ?>
            </span>
        </div>
        <div class="ticket-row">
            <span>Véhicule</span><span>
                <?= htmlspecialchars($commande['marque'] . ' ' . ($commande['modele'] ?? '')) ?>
            </span>
        </div>
        <div class="ticket-row">
            <span>Immat.</span><span>
                <?= htmlspecialchars($commande['immatriculation'] ?? '—') ?>
            </span>
        </div>
        <hr class="ticket-sep">
        <div style="font-weight:700;margin-bottom:8px;font-size:0.85rem">SERVICES</div>
        <?php foreach ($commande['services'] as $s): ?>
            <div class="ticket-row">
                <span style="font-size:0.82rem">
                    <?= htmlspecialchars($s['nom']) ?>
                </span>
                <span>
                    <?= number_format($s['prix_unitaire'], 0, ',', ' ') ?> F
                </span>
            </div>
        <?php endforeach; ?>
        <hr class="ticket-sep">
        <?php if ($commande['paiement']): ?>
            <div class="ticket-row">
                <span>Mode paiement</span>
                <strong>
                    <?= match ($commande['paiement']['mode_paiement']) {
                        'orange_money' => '🔶 Orange Money',
                        'moov_money' => '🟢 Moov Money',
                        default => '🪙 Espèces'
                    } ?>
                </strong>
            </div>
            <?php if ($commande['paiement']['reference_mobile']): ?>
                <div class="ticket-row">
                    <span>Référence</span><span style="font-size:0.75rem">
                        <?= htmlspecialchars($commande['paiement']['reference_mobile']) ?>
                    </span>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <hr class="ticket-sep">
        <div class="ticket-row ticket-total">
            <span>TOTAL PAYÉ</span>
            <span>
                <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA
            </span>
        </div>
        <hr class="ticket-sep">
        <div style="padding:12px;background:#fff8f0;border-radius:8px;text-align:center">
            <div style="font-size:0.85rem;font-weight:700;color:#FF6B00">⭐ Fidélité AutoWash CI</div>
            <div style="font-size:0.8rem;margin-top:4px">Points gagnés : <strong>+
                    <?= $commande['points_gagnes'] ?> pts
                </strong></div>
            <div style="font-size:0.75rem;color:#666;margin-top:2px">
                Niveau :
                <?= match ($commande['niveau_fidelite'] ?? 'bronze') { 'gold' => '🥇 Gold', 'silver' => '🥈 Silver', default => '🥉 Bronze'} ?>
            </div>
        </div>
        <div style="text-align:center;margin-top:16px;font-size:0.8rem;color:#666">
            Merci de votre confiance ! 🙏<br>
            <strong>AutoWash CI</strong> — Votre véhicule, notre passion.
        </div>
    </div>
</div>

<div class="no-print" style="text-align:center;margin-top:20px">
    <a href="<?= BASE_URL ?>commandes/create" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nouveau lavage
    </a>
    <a href="<?= BASE_URL ?>dashboard" class="btn btn-ghost">
        <i class="fa-solid fa-gauge-high"></i> Dashboard
    </a>
</div>
