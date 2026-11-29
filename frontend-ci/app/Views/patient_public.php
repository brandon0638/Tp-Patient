<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Patient</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="login-page">
<div class="login-container">
    <div class="login-card">

        <div class="login-logo">P</div>

        <?php if (isset($error)): ?>
            <div class="error-message"><?= esc($error) ?></div>
        <?php else: ?>
            <h1><?= esc($patient['nom']) ?> <?= esc($patient['prenom']) ?></h1>
            <p class="login-subtitle">Informations publiques</p>

            <div class="detail-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="detail-item">
                    <span>ID</span>
                    <strong><?= esc($patient['id']) ?></strong>
                </div>
                <div class="detail-item">
                    <span>Sexe</span>
                    <strong><?= esc($patient['sexe']) ?></strong>
                </div>
            </div>

            <p style="margin-top:20px;color:#6b7280;font-size:12px;">
                Informations limitees. Connectez-vous pour plus de details.
            </p>
        <?php endif; ?>

    </div>
</div>
</body>
</html>