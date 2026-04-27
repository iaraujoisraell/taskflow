<?= $this->extend('layouts/main') ?>
<?php $pageTitle = esc($task['title']); ?>
<?= $this->section('content') ?>

<div class="task-detail-layout">
    <!-- Main -->
    <div class="task-detail-main">
        <div class="card">
            <div class="card-header">
                <div class="task-title-wrap">
                    <span class="priority-badge priority-<?= $task['priority'] ?> priority-badge-lg">
                        <?= ['low'=>'Baixa','medium'=>'Média','high'=>'Alta','critical'=>'Crítica'][$task['priority']] ?>
                    </span>
                    <h2><?= esc($task['title']) ?></h2>
                </div>
                <div class="action-btns">
                    <a href="<?= base_url('tasks/' . $task['id'] . '/edit') ?>" class="btn btn-ghost btn-sm">
                        <i class="fa-regular fa-pen-to-square"></i> Editar
                    </a>
                    <form action="<?= base_url('tasks/' . $task['id'] . '/delete') ?>" method="POST" class="inline-form">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-ghost btn-sm danger"
                                onclick="return confirm('Excluir esta tarefa?')">
                            <i class="fa-regular fa-trash-can"></i> Excluir
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <?php if ($task['description']): ?>
                <div class="task-description">
                    <?= nl2br(esc($task['description'])) ?>
                </div>
                <?php else: ?>
                <p class="text-muted">Nenhuma descrição.</p>
                <?php endif; ?>

                <!-- Tags -->
                <?php if (!empty($taskTagIds)): ?>
                <div class="task-tags mt-3">
                    <?php foreach ($tags as $tag): ?>
                    <?php if (in_array($tag['id'], $taskTagIds)): ?>
                    <span class="tag-chip" style="background:<?= $tag['color'] ?>22;color:<?= $tag['color'] ?>;border-color:<?= $tag['color'] ?>44">
                        <?= esc($tag['name']) ?>
                    </span>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Subtasks -->
        <?php if (!empty($subtasks)): ?>
        <div class="card">
            <div class="card-header">
                <h3>Subtarefas</h3>
                <span class="badge"><?= count(array_filter($subtasks, fn($s) => $s['status'] === 'done')) ?>/<?= count($subtasks) ?></span>
            </div>
            <div class="card-body p0">
                <div class="task-list">
                    <?php foreach ($subtasks as $sub): ?>
                    <a href="<?= base_url('tasks/' . $sub['id']) ?>" class="task-row <?= $sub['status'] === 'done' ? 'row-done' : '' ?>">
                        <span class="priority-dot priority-<?= $sub['priority'] ?>"></span>
                        <span class="task-row-title"><?= esc($sub['title']) ?></span>
                        <span class="status-badge status-<?= $sub['status'] ?>">
                            <?= ['backlog'=>'Backlog','todo'=>'A fazer','in_progress'=>'Em progresso','review'=>'Revisão','done'=>'Concluído'][$sub['status']] ?>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Comments -->
        <div class="card">
            <div class="card-header">
                <h3>Comentários</h3>
                <span class="badge"><?= count($comments) ?></span>
            </div>
            <div class="card-body">
                <?php foreach ($comments as $c): ?>
                <div class="comment-item">
                    <div class="comment-avatar">
                        <?= strtoupper(substr($c['user_name'], 0, 1)) ?>
                    </div>
                    <div class="comment-body">
                        <div class="comment-meta">
                            <strong><?= esc($c['user_name']) ?></strong>
                            <span class="text-muted">
                                <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                            </span>
                        </div>
                        <p class="comment-text"><?= nl2br(esc($c['comment'])) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <form action="<?= base_url('tasks/' . $task['id'] . '/comment') ?>" method="POST" class="comment-form">
                    <?= csrf_field() ?>
                    <div class="comment-input-wrap">
                        <div class="comment-avatar">
                            <?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?>
                        </div>
                        <textarea name="comment" rows="2" placeholder="Adicione um comentário..." required></textarea>
                    </div>
                    <div class="comment-form-actions">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-regular fa-paper-plane"></i> Comentar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="task-detail-side">
        <!-- Status change -->
        <div class="card">
            <div class="card-header"><h3>Status</h3></div>
            <div class="card-body">
                <form action="<?= base_url('tasks/' . $task['id'] . '/status') ?>" method="POST">
                    <?= csrf_field() ?>
                    <select name="status" class="select-full" onchange="this.form.submit()">
                        <?php foreach (['backlog'=>'Backlog','todo'=>'A fazer','in_progress'=>'Em progresso','review'=>'Revisão','done'=>'Concluído','cancelled'=>'Cancelado'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $task['status'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <!-- Info card -->
        <div class="card">
            <div class="card-header"><h3>Detalhes</h3></div>
            <div class="card-body">
                <div class="detail-list">
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-solid fa-folder"></i> Projeto</span>
                        <span class="detail-value">
                            <?php if ($task['project_name']): ?>
                            <span class="project-chip" style="--chip-color:<?= $task['project_color'] ?>">
                                <?= esc($task['project_name']) ?>
                            </span>
                            <?php else: ?>
                            <span class="text-muted">Sem projeto</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-regular fa-user"></i> Criado por</span>
                        <span class="detail-value"><?= esc($task['creator_name']) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-solid fa-user-check"></i> Responsável</span>
                        <span class="detail-value">
                            <?= $task['assigned_name'] ? esc($task['assigned_name']) : '<span class="text-muted">Não atribuído</span>' ?>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-regular fa-calendar"></i> Vencimento</span>
                        <span class="detail-value">
                            <?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : '<span class="text-muted">—</span>' ?>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-regular fa-clock"></i> Estimado</span>
                        <span class="detail-value">
                            <?= $task['estimated_hours'] ? $task['estimated_hours'] . 'h' : '<span class="text-muted">—</span>' ?>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-solid fa-clock"></i> Criado</span>
                        <span class="detail-value"><?= date('d/m/Y', strtotime($task['created_at'])) ?></span>
                    </div>
                    <?php if ($task['completed_at']): ?>
                    <div class="detail-row">
                        <span class="detail-label"><i class="fa-solid fa-check"></i> Concluído</span>
                        <span class="detail-value"><?= date('d/m/Y', strtotime($task['completed_at'])) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <a href="<?= base_url('tasks') ?>" class="btn btn-ghost btn-full">
            <i class="fa-solid fa-arrow-left"></i> Voltar para tarefas
        </a>
    </div>
</div>

<?= $this->endSection() ?>
