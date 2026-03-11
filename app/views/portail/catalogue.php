<?php $pageTitle = 'Catalogue des Services'; ?>
<style>
    .catalogue-hero {
        background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark) 100%);
        padding: 60px 20px 40px;
        text-align: center;
        border-bottom: 1px solid var(--border);
    }

    .catalogue-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--white);
        margin-bottom: 10px;
    }

    .catalogue-hero h1 span {
        color: var(--orange);
    }

    .catalogue-hero p {
        color: var(--text-muted);
        font-size: 1.05rem;
    }

    .cat-navbar {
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

    .cat-section-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--white);
        text-align: center;
        margin: 50px 0 25px;
    }

    .cat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto 40px;
        padding: 0 20px;
    }

    .cat-card {
        background: var(--dark-2);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 28px;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .cat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--orange);
        opacity: 0;
        transition: var(--transition);
    }

    .cat-card:hover {
        border-color: var(--orange);
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255, 107, 0, 0.1);
    }

    .cat-card:hover::before {
        opacity: 1;
    }

    .cat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .cat-card-name {
        font-weight: 700;
        font-size: 1.15rem;
        color: var(--white);
        flex: 1;
    }

    .cat-card-price {
        font-weight: 800;
        color: var(--orange);
        font-size: 1.3rem;
        white-space: nowrap;
        margin-left: 16px;
    }

    .cat-card-desc {
        font-size: 0.88rem;
        color: var(--text-muted);
        margin-bottom: 16px;
        line-height: 1.5;
    }

    .cat-card-footer {
        display: flex;
        gap: 16px;
        font-size: 0.82rem;
        color: var(--text-muted);
    }

    .cat-card-footer span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .cat-card-footer .pts {
        color: var(--gold);
    }
</style>

<nav class="cat-navbar">
    <div
        style="display:flex;align-items:center;gap:10px;font-family:'Outfit',sans-serif;font-weight:800;font-size:1.4rem;color:var(--white)">
        <span
            style="font-size:1.6rem;background:linear-gradient(135deg,var(--orange),var(--orange-dark));-webkit-background-clip:text;color:transparent">🚗</span>
        AutoWash CI
    </div>
    <div style="display:flex;gap:12px;align-items:center">
        <a href="<?= BASE_URL ?>portail" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i> Accueil</a>
        <a href="<?= BASE_URL ?>portail/mon-espace" class="btn btn-ghost btn-sm"><i class="fa-solid fa-user"></i> Mon
            Espace</a>
        <a href="<?= BASE_URL ?>login" class="btn btn-primary btn-sm"><i class="fa-solid fa-lock"></i> Espace Pro</a>
    </div>
</nav>

<section class="catalogue-hero animate-fade">
    <h1>📋 Notre <span>Catalogue</span> de Services</h1>
    <p>Tous nos tarifs en FCFA — Découvrez nos prestations et les points fidélité associés.</p>
</section>

<section style="padding-bottom:80px">
    <?php if (empty($services)): ?>
        <p style="text-align:center;color:var(--text-muted);margin-top:40px">Catalogue en cours de mise à jour.</p>
    <?php else: ?>
        <?php foreach ($services as $cat => $items): ?>
            <h2 class="cat-section-title animate-fade">
                <?= match ($cat) {
                    'lavage' => '🚿 Lavages Classiques',
                    'nettoyage' => '🧹 Nettoyage Intérieur',
                    'polishing' => '✨ Polishing & Cirage',
                    'forfait' => '📦 Forfaits Spéciaux',
                    default => '🔧 Autres Prestations'
                } ?>
            </h2>
            <div class="cat-grid">
                <?php foreach ($items as $s): ?>
                    <div class="cat-card animate-fade">
                        <div class="cat-card-header">
                            <div class="cat-card-name">
                                <?= htmlspecialchars($s['nom']) ?>
                            </div>
                            <div class="cat-card-price">
                                <?= number_format($s['prix'], 0, ',', ' ') ?> F
                            </div>
                        </div>
                        <?php if (!empty($s['description'])): ?>
                            <p class="cat-card-desc">
                                <?= htmlspecialchars($s['description']) ?>
                            </p>
                        <?php endif; ?>
                        <div class="cat-card-footer">
                            <span><i class="fa-solid fa-clock"></i>
                                <?= $s['duree_minutes'] ?> min
                            </span>
                            <span class="pts"><i class="fa-solid fa-star"></i> +
                                <?= floor($s['prix'] / 1000) ?> pts fidélité
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div style="text-align:center;margin-top:50px">
        <a href="<?= BASE_URL ?>portail" class="btn btn-primary btn-lg" style="padding:14px 40px;font-size:1rem">
            <i class="fa-solid fa-arrow-left"></i> Retour à l'accueil
        </a>
    </div>
</section>

<footer
    style="text-align:center;padding:30px 20px;border-top:1px solid var(--border);color:var(--text-muted);font-size:0.85rem">
    <p>©
        <?= date('Y') ?> AutoWash CI — Tous droits réservés.
    </p>
</footer>
