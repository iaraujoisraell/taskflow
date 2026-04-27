<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Projetos'; ?>
<?= $this->section('content') ?>

<div class="page-toolbar">
    <div class="toolbar-left"></div>
    <div class="toolbar-right">
        <a href="<?= base_url('projects/create') ?>" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Novo Projeto
        </a>
    </div>
</div>

<?php if (empty($projects)): ?>
<div class="card mt-4">
    <div class="empty-state">
        <div class="empty-icon"><i class="fa-solid fa-folder-open"></i></div>
        <h3>Nenhum projeto ainda</h3>
        <p>Organize suas tarefas em projetos para melhor controle.</p>
        <a href="<?= base_url('projects/create') ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Criar Projeto
        </a>
    </div>
</div>
<?php else: ?>
<div class="projects-grid mt-4">
    <?php foreach ($projects as $p): ?>
    <?php $prog = $p['task_count'] > 0 ? round($p['done_count'] / $p['task_count'] * 100) : 0; ?>
    <div class="project-card">
        <div class="project-card-top" style="background:<?= $p['color'] ?>"></div>
        <div class="project-card-body">
            <h3 class="project-card-title"><?= esc($p['name']) ?></h3>
            <p class="project-card-desc"><?= esc($p['description']) ?: '<em>Sem descrição</em>' ?></p>

            <div class="project-card-progress">
                <div class="project-card-progress-bar">
                    <div class="progress-fill" style="width:<?= $prog ?>%;background:<?= $p['color'] ?>"></div>
                </div>
                <div class="project-card-meta">
                    <span><?= $p['task_count'] ?> tarefas</span>
                    <span><?= $prog ?>% concluído</span>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:8px;">
                <span class="project-status-badge status-<?= $p['status'] ?>">
                    <?= ['active'=>'Ativo','paused'=>'Pausado','completed'=>'Concluído','archived'=>'Arquivado'][$p['status']] ?>
                </span>
                <span class="badge"><?= $p['member_count'] ?> membro(s)</span>
            </div>
        </div>
        <div class="project-card-footer">
            <span class="text-muted" style="font-size:11px">
                Por <?= esc($p['owner_name']) ?>
            </span>
            <div class="action-btns">
                <a href="<?= base_url('projects/' . $p['id']) ?>" class="btn btn-ghost btn-sm">
                    <i class="fa-regular fa-eye"></i> Ver
                </a>
                <a href="<?= base_url('projects/' . $p['id'] . '/edit') ?>" class="icon-btn-sm" title="Editar">
                    <i class="fa-regular fa-pen-to-square"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
