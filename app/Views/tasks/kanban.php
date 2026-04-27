<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Kanban'; ?>
<?= $this->section('content') ?>

<div class="page-toolbar">
    <div class="toolbar-left">
        <select id="projectFilter" class="filter-select" onchange="location.href=`<?= base_url('tasks/kanban') ?>?project_id=${this.value}`">
            <option value="">Todos os projetos</option>
            <?php foreach ($projects as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $projectId == $p['id'] ? 'selected' : '' ?>>
                <?= esc($p['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="toolbar-right">
        <a href="<?= base_url('tasks') ?>" class="btn btn-ghost btn-sm">
            <i class="fa-solid fa-list"></i> Lista
        </a>
        <a href="<?= base_url('tasks/create') ?>" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Nova Tarefa
        </a>
    </div>
</div>

<?php
$columns = [
    'backlog'     => ['label' => 'Backlog',       'icon' => 'fa-inbox',              'color' => '#94a3b8'],
    'todo'        => ['label' => 'A Fazer',        'icon' => 'fa-circle-dot',         'color' => '#6366f1'],
    'in_progress' => ['label' => 'Em Progresso',   'icon' => 'fa-spinner',            'color' => '#f59e0b'],
    'review'      => ['label' => 'Revisão',        'icon' => 'fa-magnifying-glass',   'color' => '#8b5cf6'],
    'done'        => ['label' => 'Concluído',      'icon' => 'fa-circle-check',       'color' => '#10b981'],
];
$priorityLabels = ['low'=>'Baixa','medium'=>'Média','high'=>'Alta','critical'=>'Crítica'];
?>

<div class="kanban-board" id="kanbanBoard">
    <?php foreach ($columns as $status => $col): ?>
    <div class="kanban-col" data-status="<?= $status ?>">
        <div class="kanban-col-header" style="--col-color:<?= $col['color'] ?>">
            <div class="col-header-left">
                <i class="fa-solid <?= $col['icon'] ?>"></i>
                <span><?= $col['label'] ?></span>
            </div>
            <span class="col-count"><?= count($board[$status]) ?></span>
        </div>

        <div class="kanban-cards" id="col-<?= $status ?>">
            <?php foreach ($board[$status] as $task): ?>
            <div class="kanban-card" draggable="true"
                 data-id="<?= $task['id'] ?>"
                 data-status="<?= $task['status'] ?>"
                 onclick="location.href='<?= base_url('tasks/' . $task['id']) ?>'">
                <div class="kanban-card-top">
                    <span class="priority-badge priority-<?= $task['priority'] ?>">
                        <?= $priorityLabels[$task['priority']] ?>
                    </span>
                    <?php if ($task['project_name']): ?>
                    <span class="project-chip-xs" style="--chip-color:<?= $task['project_color'] ?>">
                        <?= esc($task['project_name']) ?>
                    </span>
                    <?php endif; ?>
                </div>
                <h4 class="kanban-card-title"><?= esc($task['title']) ?></h4>
                <div class="kanban-card-bottom">
                    <?php if ($task['due_date']): ?>
                    <?php $isOverdue = $task['due_date'] < date('Y-m-d'); ?>
                    <span class="kanban-due <?= $isOverdue ? 'overdue' : '' ?>">
                        <i class="fa-regular fa-calendar"></i>
                        <?= date('d/m', strtotime($task['due_date'])) ?>
                    </span>
                    <?php endif; ?>
                    <?php if ($task['assigned_name']): ?>
                    <div class="avatar-xs kanban-avatar" title="<?= esc($task['assigned_name']) ?>">
                        <?= strtoupper(substr($task['assigned_name'], 0, 1)) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <a href="<?= base_url('tasks/create?status=' . $status) ?>" class="kanban-add-btn">
            <i class="fa-solid fa-plus"></i> Adicionar
        </a>
    </div>
    <?php endforeach; ?>
</div>

<script>
// Drag & Drop Kanban
let dragCard = null;

document.querySelectorAll('.kanban-card').forEach(card => {
    card.addEventListener('dragstart', e => {
        dragCard = card;
        card.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.stopPropagation();
    });
    card.addEventListener('dragend', () => {
        dragCard = null;
        card.classList.remove('dragging');
        saveOrder();
    });
    card.addEventListener('click', e => {
        if (dragCard) { e.preventDefault(); e.stopPropagation(); }
    });
});

document.querySelectorAll('.kanban-cards').forEach(col => {
    col.addEventListener('dragover', e => {
        e.preventDefault();
        const afterEl = getDragAfterEl(col, e.clientY);
        if (afterEl) col.insertBefore(dragCard, afterEl);
        else col.appendChild(dragCard);
    });
});

function getDragAfterEl(container, y) {
    const cards = [...container.querySelectorAll('.kanban-card:not(.dragging)')];
    return cards.reduce((closest, child) => {
        const box = child.getBoundingClientRect();
        const offset = y - box.top - box.height / 2;
        if (offset < 0 && offset > closest.offset) return { offset, el: child };
        return closest;
    }, { offset: Number.NEGATIVE_INFINITY }).el;
}

function saveOrder() {
    const items = [];
    document.querySelectorAll('.kanban-col').forEach(col => {
        const status = col.dataset.status;
        col.querySelectorAll('.kanban-card').forEach((card, idx) => {
            items.push({ id: card.dataset.id, status, position: idx });
        });
        // Update count
        col.querySelector('.col-count').textContent = col.querySelectorAll('.kanban-card').length;
    });

    fetch('<?= base_url('tasks/reorder') ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(items)
    });
}
</script>

<?= $this->endSection() ?>
