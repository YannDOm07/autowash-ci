<?php $pageTitle = 'AutoWash CI — Créer mon espace client'; ?>
<style>
    .inscription-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--dark) 0%, var(--dark-2) 100%);
        padding: 40px 20px;
        position: relative;
        overflow: hidden;
    }

    .inscription-wrapper::before {
        content: '';
        position: absolute;
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(255, 107, 0, 0.07) 0%, transparent 65%);
        top: -200px;
        left: -200px;
        border-radius: 50%;
        pointer-events: none;
    }

    .inscription-wrapper::after {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255, 107, 0, 0.05) 0%, transparent 65%);
        bottom: -100px;
        right: -100px;
        border-radius: 50%;
        pointer-events: none;
    }

    .inscription-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 48px 40px;
        max-width: 480px;
        width: 100%;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        position: relative;
        z-index: 1;
        animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .inscription-logo {
        text-align: center;
        margin-bottom: 32px;
    }

    .inscription-logo .brand {
        font-family: 'Outfit', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--white);
    }

    .inscription-logo .brand span {
        background: linear-gradient(135deg, var(--orange), var(--orange-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .inscription-logo .emoji-car {
        font-size: 2.8rem;
        display: block;
        margin-bottom: 8px;
    }

    .inscription-title {
        text-align: center;
        margin-bottom: 8px;
    }

    .inscription-title h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--white);
        margin: 0;
    }

    .inscription-title p {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin: 8px 0 28px;
    }

    .badge-new {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 107, 0, 0.12);
        border: 1px solid rgba(255, 107, 0, 0.3);
        border-radius: 100px;
        color: var(--orange);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 4px 12px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .form-group label span.required {
        color: var(--orange);
        margin-left: 2px;
    }

    .form-control-inscription {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: var(--white);
        font-size: 1rem;
        font-family: 'Outfit', sans-serif;
        transition: border-color 0.3s, box-shadow 0.3s;
        box-sizing: border-box;
    }

    .form-control-inscription:focus {
        outline: none;
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
        background: rgba(255, 107, 0, 0.04);
    }

    .form-control-inscription::placeholder {
        color: rgba(255,255,255,0.3);
    }

    .form-control-inscription[readonly] {
        opacity: 0.7;
        cursor: not-allowed;
        border-style: dashed;
    }

    .tel-display {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 107, 0, 0.08);
        border: 1px solid rgba(255, 107, 0, 0.25);
        border-radius: 12px;
        padding: 14px 18px;
        color: var(--white);
        font-size: 1.05rem;
        font-weight: 600;
    }

    .tel-display i {
        color: var(--orange);
    }

    .btn-inscription {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, var(--orange) 0%, var(--orange-dark) 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1.05rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: opacity 0.3s, transform 0.2s, box-shadow 0.3s;
        margin-top: 10px;
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-inscription:hover {
        opacity: 0.92;
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(255, 107, 0, 0.45);
    }

    .divider {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 24px 0 20px;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(255,255,255,0.08);
    }

    .divider span {
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    .back-link {
        display: block;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.88rem;
        text-decoration: none;
        transition: color 0.3s;
    }

    .back-link:hover {
        color: var(--orange);
    }

    .advantages {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 22px 0;
        background: rgba(255,255,255,0.02);
        border-radius: 12px;
        padding: 18px;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .advantage-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .advantage-item i {
        color: var(--orange);
        width: 16px;
    }
</style>

<nav class="navbar-public" style="display:flex;justify-content:space-between;align-items:center;padding:20px 40px;background:rgba(22,25,33,0.9);backdrop-filter:blur(10px);position:sticky;top:0;z-index:100;border-bottom:1px solid var(--border)">
    <div style="display:flex;align-items:center;gap:10px;font-family:'Outfit',sans-serif;font-weight:800;font-size:1.5rem;color:var(--white)">
        <span style="font-size:1.8rem;background:linear-gradient(135deg,var(--orange),var(--orange-dark));-webkit-background-clip:text;color:transparent">🚗</span>
        AutoWash CI
    </div>
    <a href="<?= BASE_URL ?>portail" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i> Retour à l'accueil</a>
</nav>

<div class="inscription-wrapper">
    <div class="inscription-card">

        <div class="inscription-logo">
            <span class="emoji-car">🆕</span>
            <div class="brand">Auto<span>Wash</span> CI</div>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-error" style="margin-bottom:20px">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <?= htmlspecialchars($flash['error']) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success" style="margin-bottom:20px">
                <i class="fa-solid fa-check-circle"></i>
                <?= htmlspecialchars($flash['success']) ?>
            </div>
        <?php endif; ?>

        <div style="text-align:center;margin-bottom:6px">
            <span class="badge-new"><i class="fa-solid fa-user-plus"></i> Nouveau client</span>
        </div>

        <div class="inscription-title">
            <h1>Créer mon espace client</h1>
            <p>Inscrivez-vous gratuitement et commencez à cumuler des points fidélité dès votre premier lavage.</p>
        </div>

        <div class="advantages">
            <div class="advantage-item"><i class="fa-solid fa-star"></i> Programme de fidélité — points à chaque lavage</div>
            <div class="advantage-item"><i class="fa-solid fa-calendar-check"></i> Prise de rendez-vous en ligne</div>
            <div class="advantage-item"><i class="fa-solid fa-car"></i> Suivi de l'état de vos véhicules</div>
            <div class="advantage-item"><i class="fa-solid fa-gift"></i> Lavages gratuits avec vos points</div>
        </div>

        <?php if (!empty($telephone)): ?>
        <div class="form-group">
            <label>Votre numéro (identifiant)</label>
            <div class="tel-display">
                <i class="fa-solid fa-phone"></i>
                <?= htmlspecialchars($telephone) ?>
            </div>
        </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>portail/inscription" method="POST">

            <?php if (!empty($telephone)): ?>
                <input type="hidden" name="telephone" value="<?= htmlspecialchars($telephone) ?>">
            <?php else: ?>
            <div class="form-group">
                <label for="telephone">Numéro de téléphone <span class="required">*</span></label>
                <input type="tel" id="telephone" name="telephone" class="form-control-inscription"
                       placeholder="Ex: 0700000000" pattern="[0-9\s\+\-]{8,15}" required
                       value="<?= htmlspecialchars($telephone ?? '') ?>">
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="nom">Nom de famille <span class="required">*</span></label>
                <input type="text" id="nom" name="nom" class="form-control-inscription"
                       placeholder="Ex: Koné" required autocomplete="family-name">
            </div>

            <div class="form-group">
                <label for="prenom">Prénom <span style="font-size:0.75rem;font-weight:400">(optionnel)</span></label>
                <input type="text" id="prenom" name="prenom" class="form-control-inscription"
                       placeholder="Ex: Amadou" autocomplete="given-name">
            </div>

            <button type="submit" class="btn-inscription">
                <i class="fa-solid fa-rocket"></i>
                Activer mon espace fidélité
            </button>
        </form>

        <div class="divider"><span>Déjà inscrit ?</span></div>

        <a href="<?= BASE_URL ?>portail" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Retourner à l'accueil et saisir votre numéro
        </a>

    </div>
</div>
