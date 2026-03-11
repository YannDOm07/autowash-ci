<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoWash CI — Page Introuvable</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
    <style>
        body {
            background-color: var(--dark);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Outfit', sans-serif;
            text-align: center;
        }

        .error-container {
            max-width: 500px;
            padding: 40px;
            background: var(--dark-2);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid var(--border);
        }

        .error-code {
            font-size: 6rem;
            font-weight: 800;
            color: var(--orange);
            margin: 0;
            line-height: 1;
        }

        .error-title {
            font-size: 1.5rem;
            margin: 20px 0;
        }

        .error-desc {
            color: var(--text-muted);
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="error-container">
        <h1 class="error-code">404</h1>
        <h2 class="error-title">Page Introuvable</h2>
        <p class="error-desc">Désolé, la page que vous recherchez n'existe pas ou a été déplacée.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</body>

</html>
