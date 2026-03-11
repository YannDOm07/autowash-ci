<?php
// Layout Admin - AutoWash CI
Auth::startSession();
$user = Auth::getUser();
$flash = $this->getFlash() ?? (isset($flash) ? $flash : null);
$currentUrl = $_GET['url'] ?? '';
function isActive(string $path): string
{
    global $currentUrl;
    return str_starts_with((string) $currentUrl, $path) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?>
        <?= APP_NAME ?>
    </title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="app-wrapper">

        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">🚗</div>
                <div>
                    <div class="brand-name">Auto<span>Wash</span> CI</div>
                    <div class="brand-sub">Centre de lavage automobile</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section-title">Principal</div>
                <a href="<?= BASE_URL ?>dashboard" class="nav-item <?= isActive('dashboard') ?>">
                    <i class="fa-solid fa-gauge-high"></i> Tableau de bord
                </a>

                <div class="nav-section-title">Gestion</div>
                <a href="<?= BASE_URL ?>clients" class="nav-item <?= isActive('client') ?>">
                    <i class="fa-solid fa-users"></i> Clients
                </a>
                <a href="<?= BASE_URL ?>vehicules" class="nav-item <?= isActive('vehicule') ?>">
                    <i class="fa-solid fa-car"></i> Véhicules
                </a>
                <a href="<?= BASE_URL ?>commandes" class="nav-item <?= isActive('commande') ?>">
                    <i class="fa-solid fa-list-check"></i> Commandes
                </a>
                <a href="<?= BASE_URL ?>commandes/create" class="nav-item">
                    <i class="fa-solid fa-plus-circle"></i> <span style="color:var(--orange)">Nouveau lavage</span>
                </a>
                <a href="<?= BASE_URL ?>commandes/planning" class="nav-item <?= isActive('commandes/planning') ?>">
                    <i class="fa-solid fa-calendar-day"></i> Planning du jour
                </a>
                <a href="<?= BASE_URL ?>rendez-vous" class="nav-item <?= isActive('rendez-vous') ?>">
                    <i class="fa-solid fa-calendar-plus"></i> Rendez-vous
                </a>

                <div class="nav-section-title">Caisse</div>
                <a href="<?= BASE_URL ?>caisse/ouvrir" class="nav-item <?= isActive('caisse') ?>">
                    <i class="fa-solid fa-cash-register"></i> Caisse
                </a>
                <a href="<?= BASE_URL ?>fidelite" class="nav-item <?= isActive('fidelite') ?>">
                    <i class="fa-solid fa-star"></i> Fidélité
                </a>

                <?php if (Auth::isAdmin()): ?>
                    <div class="nav-section-title">Administration</div>
                    <a href="<?= BASE_URL ?>services" class="nav-item <?= isActive('service') ?>">
                        <i class="fa-solid fa-spray-can-sparkles"></i> Services
                    </a>
                    <a href="<?= BASE_URL ?>reporting" class="nav-item <?= isActive('reporting') ?>">
                        <i class="fa-solid fa-chart-line"></i> Reporting <span class="badge">Admin</span>
                    </a>
                <?php endif; ?>

                <div class="nav-section-title">Portail</div>
                <a href="<?= BASE_URL ?>portail" class="nav-item" target="_blank">
                    <i class="fa-solid fa-globe"></i> Portail Client
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['nom'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div>
                        <div class="user-name">
                            <?= htmlspecialchars(explode(' ', $user['nom'] ?? 'Utilisateur')[0]) ?>
                        </div>
                        <div class="user-role">
                            <?php if (Auth::isAdmin()): ?><span style="color:var(--orange)">⭐ Admin</span>
                            <?php else: ?><span style="color:var(--green)">🧾 Caissier</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="<?= BASE_URL ?>logout" class="logout-btn" title="Déconnexion">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <header class="top-header">
                <button class="btn btn-ghost btn-sm" id="sidebarToggle" style="display:none">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="page-title">
                    <?= isset($pageTitle) ? $pageTitle : 'Tableau de bord' ?>
                </h1>
                <div class="header-actions">
                    <a href="<?= BASE_URL ?>commandes/create" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-plus"></i> Nouveau lavage
                    </a>
                    <a href="<?= BASE_URL ?>commandes/planning" class="btn btn-ghost btn-sm">
                        <i class="fa-solid fa-calendar"></i> Planning
                    </a>
                </div>
            </header>

            <main class="page-content">
                <?php if ($flash): ?>
                    <div
                        class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'error' : 'info') ?>">
                        <i
                            class="fa-solid fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'exclamation-triangle' : 'info-circle') ?>"></i>
                        <?= htmlspecialchars($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <?php require_once $content; ?>
            </main>
        </div>
    </div>

    <script>
        // Sidebar toggle mobile
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        if (window.innerWidth <= 768) {
            toggle.style.display = 'flex';
            toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
        }
    </script>
    <?php if (isset($extraScripts))
        echo $extraScripts; ?>
</body>

</html>

