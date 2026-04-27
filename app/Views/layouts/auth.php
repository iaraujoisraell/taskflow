<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Acesso' ?> | TaskFlow</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body class="auth-body">

<div class="auth-bg">
    <div class="auth-bg-grid"></div>
    <div class="auth-bg-glow"></div>
</div>

<div class="auth-wrap">
    <div class="auth-brand">
        <div class="auth-logo">
            <i class="fa-solid fa-bolt"></i>
        </div>
        <h1 class="auth-title">TaskFlow</h1>
        <p class="auth-subtitle">Gerencie tudo. Entregue mais.</p>
    </div>

    <div class="auth-card">
        <?php if (session()->getFlashdata('success')): ?>
        <div class="flash flash-success">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="flash flash-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <span><?= session()->getFlashdata('error') ?></span>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
        <div class="flash flash-error">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
