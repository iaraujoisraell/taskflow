<?= $this->extend('layouts/main') ?>
<?php $pageTitle = esc($project['name']); ?>
<?= $this->section('content') ?>
<div class="page-toolbar">
<div class="toolbar-left"><h2 style="font-size:18px;font-weight:800;"><?= esc($project['name']) ?></h2></div>
<div class="toolbar-right">
<a href="<?= base_url('tasks/create?project_id='.$project['id']) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nova Tarefa</a>
<a href="<?= base_url('projects/'.$project['id'].'/edit') ?>" class="btn btn-ghost btn-sm">Editar</a>
</div></div>
<div class="dashboard-grid mt-4">
<div class="dash-col-main">
<div class="card"><div class="card-header"><h3>Progresso</h3><span class="badge"><?= $project['progress'] ?>%</span></div>
<div class="card-body"><div style="height:10px;background:var(--bg-4);border-radius:99px;overflow:hidden;">
<div style="height:100%;width:<?= $project['progress'] ?>%;background:<?= $project['color'] ?>;border-radius:99px;"></div></div></div></div>
<?php if(empty($tasks)): ?>
<div class="card"><div class="empty-state"><div class="empty-icon"><i class="fa-solid fa-list-check"></i></div>
<h3>Nenhuma tarefa</h3><a href="<?= base_url('tasks/create?project_id='.$project['id']) ?>" class="btn btn-primary">Nova Tarefa</a></div></div>
<?php else: ?>
<div class="card"><div class="card-body p0"><div class="task-list">
<?php foreach($tasks as $t): ?>
<a href="<?= base_url('tasks/'.$t['id']) ?>" class="task-row">
<span class="priority-dot priority-<?= $t['priority'] ?>"></span>
<span class="task-row-title"><?= esc($t['title']) ?></span>
<span class="status-badge status-<?= $t['status'] ?>"><?= $t['status'] ?></span>
</a><?php endforeach; ?>
</div></div></div><?php endif; ?>
</div>
<div class="dash-col-side">
<div class="card"><div class="card-header"><h3>Membros</h3></div><div class="card-body">
<?php foreach($project['members'] as $m): ?>
<div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
<div class="avatar-xs"><?= strtoupper(substr($m['name'],0,1)) ?></div>
<span style="font-size:13px;"><?= esc($m['name']) ?></span></div><?php endforeach; ?>
<form action="<?= base_url('projects/'.$project['id'].'/members') ?>" method="POST" style="margin-top:12px;"><?= csrf_field() ?>
<select name="user_id" style="width:100%;background:var(--bg-3);border:1px solid var(--border);border-radius:8px;padding:8px;color:var(--text);margin-bottom:8px;">
<option value="">Adicionar membro...</option>
<?php foreach($users as $u): ?><option value="<?= $u['id'] ?>"><?= esc($u['name']) ?></option><?php endforeach; ?>
</select><button type="submit" class="btn btn-ghost btn-sm btn-full">Adicionar</button></form>
</div></div>
<a href="<?= base_url('projects') ?>" class="btn btn-ghost btn-full mt-4">← Voltar</a>
</div></div>
<?= $this->endSection() ?>
