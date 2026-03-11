<?php $pageTitle = 'Prendre Rendez-vous'; ?>
<style>
    .rdv-navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 40px;
        background: rgba(22, 25, 33, 0.95);
        backdrop-filter: blur(10px);
        position: sticky;
        top: 0;
        z-index: 100;
        border-bottom: 1px solid var(--border);
    }

    .rdv-hero {
        background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark) 100%);
        padding: 50px 20px 40px;
        text-align: center;
        border-bottom: 1px solid var(--border);
    }

    .rdv-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--white);
        margin-bottom: 8px;
    }

    .rdv-hero h1 span {
        color: var(--orange);
    }

    .rdv-form-container {
        max-width: 680px;
        margin: -20px auto 60px;
        padding: 0 20px;
    }

    .rdv-form-card {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 36px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--white);
        margin-bottom: 8px;
        font-size: 0.92rem;
    }

    .form-group label span.required {
        color: var(--orange);
    }

    .form-group .form-hint {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 12px 16px;
        background: var(--dark-3);
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--white);
        font-size: 0.95rem;
        transition: var(--transition);
        box-sizing: border-box;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
    }

    .form-select {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23999' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px 12px;
        padding-right: 40px;
    }

    textarea.form-control {
        min-height: 80px;
        resize: vertical;
    }

    .date-time-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .paiement-section {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid var(--border);
    }

    .paiement-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-weight: 600;
        color: var(--white);
        margin-bottom: 16px;
    }

    .paiement-toggle input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--orange);
    }

    .paiement-fields {
        display: none;
        padding: 20px;
        background: rgba(255, 107, 0, 0.05);
        border: 1px solid rgba(255, 107, 0, 0.15);
        border-radius: 14px;
    }

    .paiement-fields.show {
        display: block;
    }

    .mode-paiement-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }

    .mode-paiement-option {
        position: relative;
    }

    .mode-paiement-option input {
        position: absolute;
        opacity: 0;
    }

    .mode-paiement-option label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 16px;
        background: var(--dark-3);
        border: 2px solid var(--border);
        border-radius: 12px;
        cursor: pointer;
        transition: var(--transition);
        font-weight: 600;
        color: var(--white);
        font-size: 0.9rem;
    }

    .mode-paiement-option input:checked+label {
        border-color: var(--orange);
        background: rgba(255, 107, 0, 0.1);
    }

    .mode-paiement-option label .op-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .orange-bg {
        background: rgba(255, 107, 0, 0.2);
        color: var(--orange);
    }

    .moov-bg {
        background: rgba(0, 102, 255, 0.2);
        color: #0066FF;
    }

    .submit-section {
        margin-top: 28px;
        text-align: center;
    }

    .submit-section .btn {
        padding: 14px 40px;
        font-size: 1rem;
    }

    .service-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }

    .service-chip {
        padding: 6px 14px;
        background: var(--dark-3);
        border: 1px solid var(--border);
        border-radius: 20px;
        font-size: 0.82rem;
        color: var(--text-muted);
        cursor: pointer;
        transition: var(--transition);
        user-select: none;
    }

    .service-chip:hover,
    .service-chip.selected {
        background: rgba(255, 107, 0, 0.15);
        border-color: var(--orange);
        color: var(--orange);
    }
</style>

<nav class="rdv-navbar">
    <div
        style="display:flex;align-items:center;gap:10px;font-family:'Outfit',sans-serif;font-weight:800;font-size:1.4rem;color:var(--white)">
        <span style="font-size:1.6rem">🚗</span> AutoWash CI
    </div>
    <div style="display:flex;gap:12px;align-items:center">
        <a href="<?= BASE_URL ?>portail/mon-espace" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i>
            Mon Espace</a>
        <a href="<?= BASE_URL ?>portail/catalogue" class="btn btn-ghost btn-sm"><i class="fa-solid fa-tags"></i>
            Catalogue</a>
    </div>
</nav>

<section class="rdv-hero animate-fade">
    <h1>📅 Prendre un <span>Rendez-vous</span></h1>
    <p style="color:var(--text-muted)">
        <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?> — Réservez votre créneau en quelques
        clics.
    </p>
</section>

<div class="rdv-form-container">
    <div class="rdv-form-card animate-fade">
        <form action="<?= BASE_URL ?>portail/rdv" method="POST" id="rdvForm">

            <!-- Véhicule -->
            <div class="form-group">
                <label><i class="fa-solid fa-car" style="color:var(--orange)"></i> Véhicule <span
                        class="required">*</span></label>
                <?php if (empty($vehicules)): ?>
                    <p style="color:var(--text-muted);font-size:0.88rem">Aucun véhicule enregistré. Le véhicule sera
                        renseigné sur place.</p>
                    <input type="hidden" name="vehicule_id" value="">
                <?php else: ?>
                    <select name="vehicule_id" class="form-select" required>
                        <option value="">-- Sélectionnez votre véhicule --</option>
                        <?php foreach ($vehicules as $v): ?>
                            <option value="<?= $v['id'] ?>">
                                <?= htmlspecialchars($v['marque'] . ' ' . ($v['modele'] ?? '')) ?>
                                <?= $v['immatriculation'] ? ' — ' . htmlspecialchars($v['immatriculation']) : '' ?>
                                <?= $v['couleur'] ? ' (' . htmlspecialchars($v['couleur']) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>

            <!-- Date & Heure -->
            <div class="form-group">
                <label><i class="fa-solid fa-calendar" style="color:var(--orange)"></i> Date et Heure <span
                        class="required">*</span></label>
                <div class="date-time-row">
                    <input type="date" name="date_rdv" class="form-control"
                        min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    <select name="heure_rdv" class="form-select" required>
                        <option value="">-- Heure --</option>
                        <?php for ($h = 7; $h <= 18; $h++): ?>
                            <option value="<?= str_pad($h, 2, '0', STR_PAD_LEFT) ?>:00">
                                <?= str_pad($h, 2, '0', STR_PAD_LEFT) ?>:00
                            </option>
                            <?php if ($h < 18): ?>
                                <option value="<?= str_pad($h, 2, '0', STR_PAD_LEFT) ?>:30">
                                    <?= str_pad($h, 2, '0', STR_PAD_LEFT) ?>:30
                                </option>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-hint">Ouvert de 7h à 18h, du Lundi au Samedi.</div>
            </div>

            <!-- Services souhaités -->
            <div class="form-group">
                <label><i class="fa-solid fa-list-check" style="color:var(--orange)"></i> Services souhaités</label>
                <div class="service-chips" id="serviceChips">
                    <?php foreach ($services as $s): ?>
                        <span class="service-chip" data-name="<?= htmlspecialchars($s['nom']) ?>"
                            data-prix="<?= $s['prix'] ?>" onclick="toggleChip(this)">
                            <?= htmlspecialchars($s['nom']) ?> (
                            <?= number_format($s['prix'], 0, ',', ' ') ?> F)
                        </span>
                    <?php endforeach; ?>
                </div>
                <textarea name="services_notes" class="form-control" id="servicesNotes"
                    placeholder="Décrivez les services souhaités ou ajoutez des précisions..."></textarea>
                <div class="form-hint">Cliquez sur les services ci-dessus pour les ajouter, ou tapez directement.</div>
            </div>

            <!-- Estimation du montant -->
            <div class="form-group" id="estimationSection" style="display:none">
                <div
                    style="padding:14px 18px;background:rgba(255,215,0,0.08);border:1px solid rgba(255,215,0,0.2);border-radius:12px;display:flex;justify-content:space-between;align-items:center">
                    <span style="color:var(--white);font-weight:600"><i class="fa-solid fa-calculator"
                            style="color:var(--gold)"></i> Estimation</span>
                    <span id="estimationMontant" style="font-weight:800;color:var(--gold);font-size:1.2rem">0 F</span>
                </div>
                <input type="hidden" name="montant_estime" id="montantEstime" value="0">
            </div>

            <!-- Section paiement Mobile Money -->
            <div class="paiement-section">
                <label class="paiement-toggle">
                    <input type="checkbox" id="togglePaiement" onchange="togglePaiementFields()">
                    <span><i class="fa-solid fa-mobile-screen-button" style="color:var(--orange)"></i>
                        Payer en ligne via Mobile Money <span
                            style="font-size:0.8rem;color:var(--text-muted);font-weight:400">(Innovation)</span></span>
                </label>

                <div class="paiement-fields" id="paiementFields">
                    <div class="mode-paiement-grid">
                        <div class="mode-paiement-option">
                            <input type="radio" name="mode_paiement" value="orange_money" id="orangeMoney">
                            <label for="orangeMoney">
                                <span class="op-icon orange-bg">📱</span>
                                Orange Money
                            </label>
                        </div>
                        <div class="mode-paiement-option">
                            <input type="radio" name="mode_paiement" value="moov_money" id="moovMoney">
                            <label for="moovMoney">
                                <span class="op-icon moov-bg">📱</span>
                                Moov Money
                            </label>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:0.85rem">Numéro Mobile Money</label>
                        <input type="tel" name="numero_mobile" class="form-control" placeholder="Ex: 07 00 00 00 00"
                            pattern="[0-9\s\+\-]{8,15}" value="<?= htmlspecialchars($client['telephone']) ?>">
                    </div>
                    <div class="form-hint" style="margin-top:8px;color:var(--orange)">
                        <i class="fa-solid fa-info-circle"></i> Une demande de paiement sera envoyée à ce numéro pour
                        confirmer votre réservation.
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="submit-section">
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%">
                    <i class="fa-solid fa-calendar-check"></i> Confirmer mon Rendez-vous
                </button>
                <p style="font-size:0.78rem;color:var(--text-muted);margin-top:10px">
                    En confirmant, vous réservez un créneau dans notre centre de lavage.
                </p>
            </div>
        </form>
    </div>
</div>

<footer
    style="text-align:center;padding:30px 20px;border-top:1px solid var(--border);color:var(--text-muted);font-size:0.85rem">
    <p>©
        <?= date('Y') ?> AutoWash CI — Tous droits réservés.
    </p>
</footer>

<script>
    let selectedServices = [];
    let totalEstime = 0;

    function toggleChip(el) {
        const name = el.dataset.name;
        const prix = parseInt(el.dataset.prix) || 0;

        if (el.classList.contains('selected')) {
            el.classList.remove('selected');
            selectedServices = selectedServices.filter(s => s !== name);
            totalEstime -= prix;
        } else {
            el.classList.add('selected');
            selectedServices.push(name);
            totalEstime += prix;
        }

        document.getElementById('servicesNotes').value = selectedServices.join(', ');
        document.getElementById('montantEstime').value = totalEstime;
        document.getElementById('estimationMontant').textContent = totalEstime.toLocaleString('fr-FR') + ' F';
        document.getElementById('estimationSection').style.display = totalEstime > 0 ? 'block' : 'none';
    }

    function togglePaiementFields() {
        const fields = document.getElementById('paiementFields');
        const checked = document.getElementById('togglePaiement').checked;
        fields.classList.toggle('show', checked);
    }
</script>
