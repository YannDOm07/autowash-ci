<?php $pageTitle = 'AutoWash CI — Accueil'; ?>
<style>
    /* Style spécifique à la Landing Page (Portail) */
    .hero-section {
        background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark) 100%);
        position: relative;
        overflow: hidden;
        padding: 80px 20px;
        text-align: center;
        border-bottom: 1px solid var(--border);
    }

    .hero-section::before {
        content: '';
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255, 107, 0, 0.08) 0%, transparent 70%);
        top: -200px;
        right: -200px;
        border-radius: 50%;
    }

    .hero-content {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--white);
        margin-bottom: 20px;
    }

    .hero-title span {
        color: var(--orange);
    }

    .hero-subtitle {
        font-size: 1.1rem;
        color: var(--text-muted);
        margin-bottom: 40px;
        line-height: 1.6;
    }

    .suivi-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
        max-width: 500px;
        margin: 0 auto;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .suivi-box h3 {
        color: var(--white);
        margin-bottom: 10px;
        font-weight: 700;
    }

    .suivi-box p {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .service-cat-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--white);
        text-align: center;
        margin: 60px 0 30px;
        width: 100%;
    }

    .public-service-card {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 24px;
        transition: var(--transition);
    }

    .public-service-card:hover {
        border-color: var(--orange);
        transform: translateY(-5px);
    }

    .ps-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .ps-title {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--white);
    }

    .ps-price {
        font-weight: 800;
        color: var(--orange);
        font-size: 1.2rem;
    }

    .ps-meta {
        font-size: 0.8rem;
        color: var(--text-muted);
        display: flex;
        gap: 12px;
    }

    .navbar-public {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 40px;
        background: rgba(22, 25, 33, 0.9);
        backdrop-filter: blur(10px);
        position: sticky;
        top: 0;
        z-index: 100;
        border-bottom: 1px solid var(--border);
    }
</style>

<nav class="navbar-public">
    <div
        style="display:flex;align-items:center;gap:10px;font-family:'Outfit',sans-serif;font-weight:800;font-size:1.5rem;color:var(--white)">
        <span
            style="font-size:1.8rem;background:linear-gradient(135deg,var(--orange),var(--orange-dark));-webkit-background-clip:text;color:transparent">🚗</span>
        AutoWash CI
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="<?= BASE_URL ?>portail/catalogue" class="btn btn-ghost btn-sm"><i class="fa-solid fa-tags"></i>
            Catalogue</a>
        <a href="#services" class="btn btn-ghost btn-sm">Nos Tarifs</a>
        <a href="<?= BASE_URL ?>login" class="btn btn-primary btn-sm"><i class="fa-solid fa-lock"></i> Espace Pro</a>
    </div>
</nav>

<section class="hero-section animate-fade">
    <div class="hero-content">
        <h1 class="hero-title">Le centre de lavage premium d'<span>Abidjan</span></h1>
        <p class="hero-subtitle">Confiez-nous votre véhicule, nous lui redonnerons son éclat d'origine. Prenez
            rendez-vous, suivez votre fidélité et gagnez des lavages gratuits.</p>

        <div class="suivi-box">
            <h3>💳 Espace Client & Fidélité</h3>
            <p>Saisissez votre numéro de téléphone (votre identifiant fidélité) pour suivre vos points et l'état de
                votre véhicule.</p>
            <form action="<?= BASE_URL ?>portail/mon-espace" method="POST" style="display:flex;gap:10px;margin:0">
                <input type="tel" name="telephone" class="form-control" placeholder="Ex: 0700000000"
                    pattern="[0-9\s\+\-]{8,15}" required style="flex:1">
                <button type="submit" class="btn btn-primary">Mon espace</button>
            </form>
            <p style="margin-top:14px;font-size:0.82rem;color:var(--text-muted)">
                Première visite ? <a href="<?= BASE_URL ?>portail/inscription"
                    style="color:var(--orange);font-weight:600;text-decoration:none">
                    <i class="fa-solid fa-user-plus"></i> Créer mon espace client
                </a>
            </p>
        </div>
    </div>
</section>

<section id="services" style="padding-bottom:80px">
    <?php if (empty($services)): ?>
        <p style="text-align:center;color:var(--text-muted);margin-top:40px">Catalogue en cours de mise à jour.</p>
    <?php else: ?>
        <?php foreach ($services as $cat => $items): ?>
            <h2 class="service-cat-title animate-fade">
                <?= match ($cat) {
                    'lavage' => '🚿 Lavages Classiques',
                    'nettoyage' => '🧹 Nettoyage Intérieur',
                    'traitement' => '✨ Traitements & Finitions',
                    default => '🔧 Autres Prestations'
                } ?>
            </h2>
            <div class="services-grid">
                <?php foreach ($items as $s): ?>
                    <div class="public-service-card animate-fade">
                        <div class="ps-header">
                            <div class="ps-title">
                                <?= htmlspecialchars($s['nom']) ?>
                            </div>
                            <div class="ps-price">
                                <?= number_format($s['prix'], 0, ',', ' ') ?> F
                            </div>
                        </div>
                        <?php if (!empty($s['description'])): ?>
                            <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:12px">
                                <?= htmlspecialchars($s['description']) ?>
                            </p>
                        <?php endif; ?>
                        <div class="ps-meta">
                            <span><i class="fa-solid fa-clock"></i>
                                <?= $s['duree_minutes'] ?> min
                            </span>
                            <span style="color:var(--gold)"><i class="fa-solid fa-star"></i> +
                                <?= floor($s['prix'] / 1000) ?> pts fidélité
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div style="text-align:center;margin-top:40px;display:flex;flex-direction:column;align-items:center;gap:14px">
        <div
            style="display:inline-flex;align-items:center;gap:12px;padding:16px 30px;background:rgba(255,107,0,0.1);border:1px solid rgba(255,107,0,0.3);border-radius:100px;color:var(--white);font-weight:600">
            <i class="fa-solid fa-phone" style="color:var(--orange)"></i> Pour prendre RDV, appelez le <strong>07 00 00
                00 00</strong>
        </div>
        <p style="color:var(--text-muted);font-size:0.9rem;margin:4px 0">ou</p>
        <a href="<?= BASE_URL ?>portail/catalogue" class="btn btn-primary btn-lg"
            style="padding:14px 36px;font-size:1rem">
            <i class="fa-solid fa-tags"></i> Voir le catalogue complet
        </a>
    </div>
</section>

<footer
    style="text-align:center;padding:40px 20px;border-top:1px solid var(--border);color:var(--text-muted);font-size:0.875rem">
    <p>©
        <?= date('Y') ?> AutoWash CI — Tous droits réservés.
    </p>
</footer>
