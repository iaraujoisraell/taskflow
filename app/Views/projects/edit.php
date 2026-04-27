<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Editar Projeto'; ?>
<?= $this->section('content') ?>
<div class="form-page"><div class="form-card">
<div class="form-card-header"><h2>Editar Projeto</h2><a href="<?= base_url('projects/'.$project['id']) ?>" class="btn btn-ghost btn-sm">← Voltar</a></div>
<form action="<?= base_url('projects/'.$project['id'].'/edit') ?>" method="POST"><?= csrf_field() ?>
<div style="padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
<div class="form-group" style="grid-column:1/-1"><label>Nome *</label><input type="text" name="name" value="<?= old('name',$project['name']) ?>" required></div>
<div class="form-group" style="grid-column:1/-1"><label>Descrição</label><textarea name="description" rows="3"><?= old('description',$project['description']) ?></textarea></div>
<div class="form-group"><label>Status *</label><select name="status" required>
<?php foreach(['active'=>'Ativo','paused'=>'Pausado','completed'=>'Concluído','archived'=>'Arquivado'] as $v=>$l): ?>
<option value="<?= $v ?>" <?= old('status',$project['status'])===$v?'selected':'' ?>><?= $l ?></option>
<?php endforeach; ?></select></div>
<div class="form-group"><label>Prioridade *</label><select name="priority" required>
<?php foreach(['low'=>'Baixa','medium'=>'Média','high'=>'Alta','critical'=>'Crítica'] as $v=>$l): ?>
<option value="<?= $v ?>" <?= old('priority',$project['priority'])===$v?'selected':'' ?>><?= $l ?></option>
<?php endforeach; ?></select></div>
<div class="form-group"><label>Data Início</label><input type="date" name="start_date" value="<?= old('start_date',$project['start_date']) ?>"></div>
<div class="form-group"><label>Data Término</label><input type="date" name="end_date" value="<?= old('end_date',$project['end_date']) ?>"></div>
<div class="form-group"><label>Cor</label><input type="color" name="color" value="<?= old('color',$project['color']) ?>" style="width:48px;height:36px;padding:2px;border-radius:8px;border:1px solid #2d3548;background:#1e2536;cursor:pointer;"></div>
</div>
<div class="form-actions"><a href="<?= base_url('projects/'.$project['id']) ?>" class="btn btn-ghost">Cancelar</a><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar</button></div>
</form></div></div>
<?= $this->endSection() ?>
