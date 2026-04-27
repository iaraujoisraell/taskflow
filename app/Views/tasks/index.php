<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Tarefas'; ?>
<?= $this->section('content') ?>

<!-- Toolbar -->
<div class="page-toolbar">
    <div class="toolbar-left">
        <form method="GET" action="" class="filter-form" id="filterForm">
            <div class="filter-group">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
                           placeholder="Buscar tarefas..." class="search-input">
                </div>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">Todos os status</option>
                    <?php foreach (['backlog'=>'Backlog','todo'=>'A fazer','in_progress'=>'Em progresso','review'=>'Revisão','done'=>'Concluído','cancelled'=>'Cancelado'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($filters['status'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="priority" class="filter-select" onchange="this.form.submit()">
                    <option value="">Toda prioridade</option>
                    <?php foreach (['low'=>'Baixa','medium'=>'Média','high'=>'Alta','critical'=>'Crítica'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($filters['priority'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="project_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">Todos os projetos</option>
                    <option value="none" <?= ($filters['project_id'] ?? '') === 'none' ? 'selected' : '' ?>>Sem projeto</option>
                    <?php foreach ($projects as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($filters['project_id'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty(array_filter($filters))): ?>
                <a href="<?= base_url('tasks') ?>" class="btn btn-ghost btn-sm">
                    <i class="fa-solid fa-xmark"></i> Limpar
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="toolbar-right">
        <a href="<?= base_url('tasks/kanban') ?>" class="btn btn-ghost btn-sm">
            <i class="fa-solid fa-table-columns"></i> Kanban
        </a>
        <a href="<?= base_url('tasks/create') ?>" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Nova Tarefa
        </a>
    </div>
</div>

<!-- Task Table -->
<div class="card mt-4">
    <div class="card-body p0">
        <?php if (empty($tasks)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-inbox"></i></div>
            <h3>Nenhuma tarefa encontrada</h3>
            <p>Crie sua primeira tarefa para começar a organizar seu trabalho.</p>
            <a href="<?= base_url('tasks/create') ?>" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Nova Tarefa
            </a>
        </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:40px"></th>
                    <th>Título</th>
                    <th>Projeto</th>
                    <th>Responsável</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Vencimento</th>
                    <th style="width:80px">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <tr class="<?= $task['status'] === 'done' ? 'row-done' : '' ?>">
                    <td>
                        <button class="check-btn <?= $task['status'] === 'done' ? 'checked' : '' ?>"
                                onclick="toggleStatus(<?= $task['id'] ?>, this)"
                                data-status="<?= $task['status'] ?>">
                            <i class="fa-solid fa-check"></i>
                        </button>
                    </td>
                    <td>
                        <a href="<?= base_url('tasks/' . $task['id']) ?>" class="task-link">
                            <?= esc($task['title']) ?>
                        </a>
                    </td>
                    <td>
                        <?php if ($task['project_name']): ?>
                        <span class="project-chip" style="--chip-color:<?= $task['project_color'] ?>">
                            <?= esc($task['project_name']) ?>
                        </span>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($task['assigned_name']): ?>
                        <div class="user-mini">
                            <div class="avatar-xs"><?= strtoupper(substr($task['assigned_name'], 0, 1)) ?></div>
                            <span><?= esc($task['assigned_name']) ?></span>
                        </div>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="priority-badge priority-<?= $task['priority'] ?>">
                            <?= ['low'=>'Baixa','medium'=>'Média','high'=>'Alta','critical'=>'Crítica'][$task['priority']] ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?= $task['status'] ?>">
                            <?= ['backlog'=>'Backlog','todo'=>'A fazer','in_progress'=>'Em progresso','review'=>'Revisão','done'=>'Concluído','cancelled'=>'Cancelado'][$task['status']] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($task['due_date']): ?>
                        <?php
                        $isOverdue = $task['due_date'] < date('Y-m-d') && !in_array($task['status'], ['done','cancelled']);
                        ?>
                        <span class="due-date <?= $isOverdue ? 'overdue' : '' ?>">
                            <?= $isOverdue ? '<i class="fa-solid fa-triangle-exclamation"></i>' : '' ?>
                            <?= date('d/m/Y', strtotime($task['due_date'])) ?>
                        </span>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= base_url('tasks/' . $task['id']) ?>" class="icon-btn-sm" title="Ver">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="<?= base_url('tasks/' . $task['id'] . '/edit') ?>" class="icon-btn-sm" title="Editar">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            <form action="<?= base_url('tasks/' . $task['id'] . '/delete') ?>" method="POST" class="inline-form">
                                <?= csrf_field() ?>
                                <button type="submit" class="icon-btn-sm danger" title="Excluir"
                                        onclick="return confirm('Excluir esta tarefa?')">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="table-footer">
            <span class="text-muted"><?= count($tasks) ?> tarefa(s) encontrada(s)</span>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleStatus(id, btn) {
    const isDone = btn.classList.contains('checked');
    const newStatus = isDone ? 'todo' : 'done';

    fetch(`<?= base_url('tasks/') ?>${id}/status`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `status=${newStatus}&<?= csrf_token() ?>=<?= csrf_hash() ?>`
    }).then(r => r.json()).then(data => {
        if (data.success) location.reload();
    });
}
</script>

<?= $this->endSection() ?>
