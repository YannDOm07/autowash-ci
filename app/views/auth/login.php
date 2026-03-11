<?php $pageTitle = 'Connexion'; ?>
<style>
    .login-page {
        min-height: 100vh;
        display: flex;
        background: var(--dark);
    }

    .login-left {
        flex: 1;
        background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark) 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px;
        position: relative;
        overflow: hidden;
    }

    .login-left::before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255, 107, 0, 0.08) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        border-radius: 50%;
    }

    .login-left::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(0, 154, 68, 0.06) 0%, transparent 70%);
        bottom: -50px;
        left: -50px;
        border-radius: 50%;
    }

    .login-brand {
        text-align: center;
        margin-bottom: 48px;
        z-index: 1;
    }

    .login-logo {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--orange), var(--orange-dark));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 16px;
        box-shadow: 0 12px 40px rgba(255, 107, 0, 0.3);
        animation: pulse-orange 3s infinite;
    }

    .login-title {
        font-family: 'Outfit', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--white);
    }

    .login-title span {
        color: var(--orange);
    }

    .login-tagline {
        font-size: 0.95rem;
        color: var(--text-muted);
        margin-top: 8px;
    }

    .features-list {
        z-index: 1;
        width: 100%;
        max-width: 380px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 10px;
        transition: var(--transition);
    }

    .feature-item:hover {
        background: rgba(255, 107, 0, 0.06);
        border-color: rgba(255, 107, 0, 0.2);
    }

    .feature-icon {
        font-size: 1.4rem;
    }

    .feature-text {
        font-size: 0.875rem;
        color: var(--text);
        font-weight: 500;
    }

    .feature-sub {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .login-right {
        width: 420px;
        background: var(--dark-2);
        border-left: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 40px;
    }

    .login-form-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 6px;
        text-align: center;
    }

    .login-form-sub {
        font-size: 0.85rem;
        color: var(--text-muted);
        text-align: center;
        margin-bottom: 32px;
    }

    .login-form {
        width: 100%;
    }

    .login-form .form-group {
        margin-bottom: 20px;
    }

    .input-icon-wrap {
        position: relative;
    }

    .input-icon-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 0.875rem;
    }

    .input-icon-wrap .form-control {
        padding-left: 38px;
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, var(--orange), var(--orange-dark));
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 4px 20px rgba(255, 107, 0, 0.35);
        margin-top: 8px;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(255, 107, 0, 0.5);
    }

    .demo-accounts {
        margin-top: 28px;
        padding: 18px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border);
        border-radius: 12px;
        width: 100%;
    }

    .demo-title {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 10px;
    }

    .demo-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7px 0;
        border-bottom: 1px solid var(--border);
        font-size: 0.8rem;
    }

    .demo-item:last-child {
        border-bottom: none;
    }

    .demo-role {
        font-weight: 600;
    }

    .demo-cred {
        color: var(--text-muted);
        font-family: monospace;
    }

    .fill-btn {
        background: none;
        border: none;
        color: var(--orange);
        font-size: 0.7rem;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 4px;
        transition: var(--transition);
    }

    .fill-btn:hover {
        background: rgba(255, 107, 0, 0.1);
    }

    .login-footer {
        margin-top: 32px;
        text-align: center;
    }

    .login-footer a {
        color: var(--orange);
        font-size: 0.85rem;
    }

    @media (max-width: 900px) {
        .login-left {
            display: none;
        }

        .login-right {
            width: 100%;
            border-left: none;
        }
    }
</style>

<div class="login-page">
    <div class="login-left">
        <div class="login-brand">
            <div class="login-logo">🚗</div>
            <h1 class="login-title">Auto<span>Wash</span> CI</h1>
            <p class="login-tagline">Votre partenaire de confiance pour un véhicule impeccable</p>
        </div>
        <div class="features-list">
            <div class="feature-item">
                <span class="feature-icon">💳</span>
                <div>
                    <div class="feature-text">Paiement Mobile Money</div>
                    <div class="feature-sub">Orange Money & Moov Africa acceptés</div>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">⭐</span>
                <div>
                    <div class="feature-text">Programme de Fidélité</div>
                    <div class="feature-sub">Gagnez des points à chaque lavage</div>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📅</span>
                <div>
                    <div class="feature-text">Réservation en ligne</div>
                    <div class="feature-sub">Calendrier interactif & prise de RDV</div>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📊</span>
                <div>
                    <div class="feature-text">Tableau de bord complet</div>
                    <div class="feature-sub">Suivi du CA et reporting avancé</div>
                </div>
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-form-title">Bienvenue 👋</div>
        <p class="login-form-sub">Connectez-vous à votre espace AutoWash CI</p>

        <form class="login-form" method="POST" action="<?= BASE_URL ?>login">
            <div class="form-group">
                <label class="form-label">Adresse email</label>
                <div class="input-icon-wrap">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" id="email" class="form-control" placeholder="votre@email.ci"
                        required autocomplete="email">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <div class="input-icon-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••"
                        required autocomplete="current-password">
                    <i class="fa-solid fa-eye" id="togglePwd" style="right:14px;left:auto;cursor:pointer;z-index:2"></i>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket" style="margin-right:8px"></i>
                Se connecter
            </button>
        </form>

        <div class="demo-accounts">
            <div class="demo-title">🔑 Comptes de démonstration</div>
            <div class="demo-item">
                <span class="demo-role" style="color:var(--orange)">⭐ Admin</span>
                <span class="demo-cred">admin@autowash.ci</span>
                <button class="fill-btn" onclick="fillLogin('admin@autowash.ci','password')">Remplir</button>
            </div>
            <div class="demo-item">
                <span class="demo-role" style="color:var(--green)">🧾 Caissier</span>
                <span class="demo-cred">caissier@autowash.ci</span>
                <button class="fill-btn" onclick="fillLogin('caissier@autowash.ci','password')">Remplir</button>
            </div>
            <div class="demo-item">
                <span class="demo-role" style="color:var(--info)">👤 Client</span>
                <span class="demo-cred">client@autowash.ci</span>
                <button class="fill-btn" onclick="fillLogin('client@autowash.ci','password')">Remplir</button>
            </div>
        </div>

        <div class="login-footer">
            <a href="<?= BASE_URL ?>portail"><i class="fa-solid fa-globe"></i> Portail client public</a>
        </div>
    </div>
</div>

<script>
    function fillLogin(email, pwd) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pwd;
    }
    document.getElementById('togglePwd').addEventListener('click', function () {
        const pwd = document.getElementById('password');
        pwd.type = pwd.type === 'password' ? 'text' : 'password';
        this.className = pwd.type === 'password' ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
        this.style.cssText = 'right:14px;left:auto;cursor:pointer;z-index:2;position:absolute;top:50%;transform:translateY(-50%);color:var(--text-muted)';
    });
</script>
