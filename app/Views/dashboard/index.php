<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Dashboard'; ?>
<?= $this->section('content') ?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card stat-purple">
        <div class="stat-icon"><i class="fa-solid fa-list-check"></i></div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['total'] ?></span>
            <span class="stat-label">Total de Tarefas</span>
        </div>
    </div>
    <div class="stat-card stat-blue">
        <div class="stat-icon"><i class="fa-solid fa-spinner"></i></div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['in_progress'] ?></span>
            <span class="stat-label">Em Progresso</span>
        </div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['done'] ?></span>
            <span class="stat-label">Concluídas</span>
        </div>
    </div>
    <div class="stat-card stat-red">
        <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['overdue'] ?></span>
            <span class="stat-label">Atrasadas</span>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Left column -->
    <div class="dash-col-main">

        <!-- Task distribution chart -->
        <div class="card">
            <div class="card-header">
                <h3>Distribuição de Tarefas</h3>
                <a href="<?= base_url('tasks/kanban') ?>" class="btn btn-ghost btn-sm">Ver Kanban</a>
            </div>
            <div class="card-body">
                <div class="status-bars">
                    <?php
                    $statusLabels = ['backlog'=>'Backlog','todo'=>'A fazer','in_progress'=>'Em progresso','review'=>'Revisão','done'=>'Concluído'];
                    $statusColors = ['backlog'=>'#94a3b8','todo'=>'#6366f1','in_progress'=>'#f59e0b','review'=>'#8b5cf6','done'=>'#10b981'];
                    $total = array_sum($tasksByStatus) ?: 1;
                    foreach ($tasksByStatus as $key => $count):
                        $pct = round($count / $total * 100);
                    ?>
                    <div class="status-bar-row">
                        <div class="status-bar-label">
                            <span class="status-dot" style="background:<?= $statusColors[$key] ?>"></span>
                            <?= $statusLabels[$key] ?>
                        </div>
                        <div class="status-bar-track">
                            <div class="status-bar-fill" style="width:<?= $pct ?>%;background:<?= $statusColors[$key] ?>"></div>
                        </div>
                        <span class="status-bar-count"><?= $count ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Overdue tasks -->
        <?php if (!empty($overdueTasks)): ?>
        <div class="card card-danger">
            <div class="card-header">
                <h3><i class="fa-solid fa-circle-exclamation"></i> Tarefas Atrasadas</h3>
                <span class="badge badge-red"><?= count($overdueTasks) ?></span>
            </div>
            <div class="card-body p0">
                <div class="task-list">
                    <?php foreach (array_slice($overdueTasks, 0, 5) as $task): ?>
                    <a href="<?= base_url('tasks/' . $task['id']) ?>" class="task-row">
                        <div class="task-row-left">
                            <span class="priority-dot priority-<?= $task['priority'] ?>"></span>
                            <span class="task-row-title"><?= esc($task['title']) ?></span>
                            <?php if ($task['project_name']): ?>
                            <span class="project-chip" style="--chip-color:<?= $task['project_color'] ?>">
                                <?= esc($task['project_name']) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="task-row-right">
                            <span class="overdue-badge">
                                <i class="fa-regular fa-clock"></i>
                                <?= date('d/m', strtotime($task['due_date'])) ?>
                            </span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- In progress -->
        <div class="card">
            <div class="card-header">
                <h3>Em Progresso</h3>
                <a href="<?= base_url('tasks?status=in_progress') ?>" class="btn btn-ghost btn-sm">Ver todas</a>
            </div>
            <div class="card-body p0">
                <?php if (empty($inProgressTasks)): ?>
                <div class="empty-state-sm">
                    <i class="fa-solid fa-fire-flame-curved"></i>
                    <p>Nenhuma tarefa em progresso</p>
                </div>
                <?php else: ?>
                <div class="task-list">
                    <?php foreach (array_slice($inProgressTasks, 0, 6) as $task): ?>
                    <a href="<?= base_url('tasks/' . $task['id']) ?>" class="task-row">
                        <div class="task-row-left">
                            <span class="priority-dot priority-<?= $task['priority'] ?>"></span>
                            <div>
                                <span class="task-row-title"><?= esc($task['title']) ?></span>
                                <?php if ($task['project_name']): ?>
                                <span class="project-chip" style="--chip-color:<?= $task['project_color'] ?>">
                                    <?= esc($task['project_name']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($task['assigned_name']): ?>
                        <div class="avatar-xs" title="<?= esc($task['assigned_name']) ?>">
                            <?= strtoupper(substr($task['assigned_name'], 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right column -->
    <div class="dash-col-side">

        <!-- Due soon -->
        <div class="card">
            <div class="card-header">
                <h3>Vence em Breve</h3>
                <span class="badge badge-yellow"><?= count($dueSoonTasks) ?></span>
            </div>
            <div class="card-body p0">
                <?php if (empty($dueSoonTasks)): ?>
                <div class="empty-state-sm">
                    <i class="fa-regular fa-calendar-check"></i>
                    <p>Nenhuma tarefa vencendo em breve</p>
                </div>
                <?php else: ?>
                <div class="task-list">
                    <?php foreach ($dueSoonTasks as $task): ?>
                    <a href="<?= base_url('tasks/' . $task['id']) ?>" class="task-row">
                        <div class="task-row-left">
                            <span class="priority-dot priority-<?= $task['priority'] ?>"></span>
                            <span class="task-row-title"><?= esc($task['title']) ?></span>
                        </div>
                        <span class="due-date-badge">
                            <?= date('d/m', strtotime($task['due_date'])) ?>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Projects -->
        <div class="card">
            <div class="card-header">
                <h3>Meus Projetos</h3>
                <a href="<?= base_url('projects/create') ?>" class="btn btn-ghost btn-sm">
                    <i class="fa-solid fa-plus"></i>
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($projects)): ?>
                <div class="empty-state-sm">
                    <i class="fa-solid fa-folder-open"></i>
                    <p>Nenhum projeto ainda</p>
                    <a href="<?= base_url('projects/create') ?>" class="btn btn-primary btn-sm">Criar projeto</a>
                </div>
                <?php else: ?>
                <div class="project-list">
                    <?php foreach ($projects as $p): ?>
                    <a href="<?= base_url('projects/' . $p['id']) ?>" class="project-item">
                        <div class="project-color-dot" style="background:<?= $p['color'] ?>"></div>
                        <div class="project-item-info">
                            <span class="project-item-name"><?= esc($p['name']) ?></span>
                            <div class="project-progress-bar">
                                <?php
                                $prog = ($p['task_count'] > 0) ? round($p['done_count'] / $p['task_count'] * 100) : 0;
                                ?>
                                <div class="progress-fill" style="width:<?= $prog ?>%;background:<?= $p['color'] ?>"></div>
                            </div>
                        </div>
                        <span class="project-task-count"><?= $p['task_count'] ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Activity feed -->
        <div class="card">
            <div class="card-header">
                <h3>Atividade Recente</h3>
            </div>
            <div class="card-body p0">
                <?php if (empty($activity)): ?>
                <div class="empty-state-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <p>Nenhuma atividade</p>
                </div>
                <?php else: ?>
                <div class="activity-feed">
                    <?php foreach ($activity as $act): ?>
                    <div class="activity-item">
                        <div class="activity-avatar">
                            <?= strtoupper(substr($act['user_name'], 0, 1)) ?>
                        </div>
                        <div class="activity-info">
                            <span class="activity-text">
                                <strong><?= esc($act['user_name']) ?></strong>
                                <?= esc($act['description']) ?>
                            </span>
                            <span class="activity-time"><?= timeAgo($act['created_at']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
function timeAgo(string $date): string {
    $diff = time() - strtotime($date);
    if ($diff < 60) return 'agora mesmo';
    if ($diff < 3600) return round($diff/60) . 'min atrás';
    if ($diff < 86400) return round($diff/3600) . 'h atrás';
    return round($diff/86400) . 'd atrás';
}
?>

<?= $this->endSection() ?>
