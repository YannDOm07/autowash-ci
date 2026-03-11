<?php
// Layout public (login, portail client)
$flash = isset($flash) ? $flash : null;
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
    <meta name="description" content="AutoWash CI - Votre centre de lavage automobile à Abidjan">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="public-wrapper">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'error' : 'info') ?>"
                style="margin: 16px; border-radius: 10px;">
                <i class="fa-solid fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>
        <?php require_once $content; ?>
    </div>
    <?php if (isset($extraScripts))
        echo $extraScripts; ?>
</body>

</html>
