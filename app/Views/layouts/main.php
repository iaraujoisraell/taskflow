<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'TaskFlow' ?> | TaskFlow</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
<?= $styles ?? '' ?>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <span class="brand-name">TaskFlow</span>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <span class="nav-label">Principal</span>
            <a href="<?= base_url('dashboard') ?>" class="nav-item <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('tasks') ?>" class="nav-item <?= strpos(uri_string(), 'tasks') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-list-check"></i>
                <span>Tarefas</span>
                <span class="nav-badge" id="myTaskCount">—</span>
            </a>
            <a href="<?= base_url('tasks/kanban') ?>" class="nav-item <?= uri_string() === 'tasks/kanban' ? 'active' : '' ?>">
                <i class="fa-solid fa-table-columns"></i>
                <span>Kanban</span>
            </a>
            <a href="<?= base_url('projects') ?>" class="nav-item <?= strpos(uri_string(), 'projects') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-folder-open"></i>
                <span>Projetos</span>
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-label">Configurações</span>
            <a href="<?= base_url('profile') ?>" class="nav-item <?= uri_string() === 'profile' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-circle"></i>
                <span>Meu Perfil</span>
            </a>
            <a href="<?= base_url('tags') ?>" class="nav-item <?= uri_string() === 'tags' ? 'active' : '' ?>">
                <i class="fa-solid fa-tags"></i>
                <span>Tags</span>
            </a>
            <?php if (session()->get('user_role') === 'admin'): ?>
            <a href="<?= base_url('users') ?>" class="nav-item <?= strpos(uri_string(), 'users') !== false ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i>
                <span>Usuários</span>
            </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- User info at bottom -->
    <div class="sidebar-user">
        <div class="user-avatar-sm">
            <?php if (session()->get('user_avatar')): ?>
                <img src="<?= base_url('uploads/' . session()->get('user_avatar')) ?>" alt="">
            <?php else: ?>
                <span><?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?></span>
            <?php endif; ?>
        </div>
        <div class="user-info-sm">
            <span class="user-name-sm"><?= esc(session()->get('user_name')) ?></span>
            <span class="user-role-sm"><?= esc(session()->get('user_role')) ?></span>
        </div>
        <a href="<?= base_url('logout') ?>" class="logout-btn" title="Sair">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>
</aside>

<!-- Main Content -->
<div class="main-wrap" id="mainWrap">
    <!-- Top Bar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="topbar-toggle" id="topbarToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="page-title">
                <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
                <?php if (isset($breadcrumb)): ?>
                <nav class="breadcrumb-nav">
                    <?php foreach ($breadcrumb as $label => $url): ?>
                        <?php if ($url): ?>
                            <a href="<?= $url ?>"><?= $label ?></a><span>/</span>
                        <?php else: ?>
                            <span class="current"><?= $label ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
                <?php endif; ?>
            </div>
        </div>
        <div class="topbar-right">
            <!-- Quick Add -->
            <a href="<?= base_url('tasks/create') ?>" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i>
                <span>Nova Tarefa</span>
            </a>

            <!-- Notifications -->
            <div class="notif-wrap" id="notifWrap">
                <button class="icon-btn" id="notifBtn">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notif-dot hidden" id="notifDot"></span>
                </button>
                <div class="notif-dropdown hidden" id="notifDropdown">
                    <div class="notif-header">
                        <span>Notificações</span>
                        <button class="text-btn" id="markAllRead">Marcar todas lidas</button>
                    </div>
                    <div class="notif-list" id="notifList">
                        <div class="notif-empty">Nenhuma notificação</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="flash-wrap">
        <?php if (session()->getFlashdata('success')): ?>
        <div class="flash flash-success" x-init>
            <i class="fa-solid fa-circle-check"></i>
            <span><?= session()->getFlashdata('success') ?></span>
            <button class="flash-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="flash flash-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <span><?= session()->getFlashdata('error') ?></span>
            <button class="flash-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
        <div class="flash flash-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
            <button class="flash-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Page Content -->
    <main class="page-content">
        <?= $this->renderSection('content') ?>
    </main>
</div>

<script src="<?= base_url('js/app.js') ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
