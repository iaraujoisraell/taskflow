<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Novo Projeto'; ?>
<?= $this->section('content') ?>
<div class="form-page"><div class="form-card">
<div class="form-card-header"><h2>Novo Projeto</h2><a href="<?= base_url('projects') ?>" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i> Voltar</a></div>
<form action="<?= base_url('projects/create') ?>" method="POST"><?= csrf_field() ?>
<div style="padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
<div class="form-group" style="grid-column:1/-1"><label>Nome <span class="required">*</span></label><input type="text" name="name" value="<?= old('name') ?>" placeholder="Nome do projeto" required></div>
<div class="form-group" style="grid-column:1/-1"><label>Descrição</label><textarea name="description" rows="3" placeholder="Objetivo do projeto..."><?= old('description') ?></textarea></div>
<div class="form-group"><label>Status *</label><select name="status" required><option value="active">Ativo</option><option value="paused">Pausado</option><option value="completed">Concluído</option><option value="archived">Arquivado</option></select></div>
<div class="form-group"><label>Prioridade *</label><select name="priority" required><option value="low">Baixa</option><option value="medium" selected>Média</option><option value="high">Alta</option><option value="critical">Crítica</option></select></div>
<div class="form-group"><label>Data Início</label><input type="date" name="start_date" value="<?= old('start_date') ?>"></div>
<div class="form-group"><label>Data Término</label><input type="date" name="end_date" value="<?= old('end_date') ?>"></div>
<div class="form-group"><label>Cor</label><input type="color" name="color" value="<?= old('color','#6366f1') ?>" style="width:48px;height:36px;padding:2px;border-radius:8px;border:1px solid #2d3548;background:#1e2536;cursor:pointer;"></div>
</div>
<div class="form-actions"><a href="<?= base_url('projects') ?>" class="btn btn-ghost">Cancelar</a><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Criar Projeto</button></div>
</form></div></div>
<?= $this->endSection() ?>
