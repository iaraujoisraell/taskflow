<?= $this->extend('layouts/main') ?>
<?php $pageTitle = 'Nova Tarefa'; ?>
<?= $this->section('content') ?>

<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h2>Nova Tarefa</h2>
            <a href="<?= base_url('tasks') ?>" class="btn btn-ghost btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Voltar
            </a>
        </div>

        <form action="<?= base_url('tasks/create') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-grid-2">
                <!-- Title - full width -->
                <div class="form-group form-full">
                    <label for="title">Título <span class="required">*</span></label>
                    <input type="text" id="title" name="title"
                           value="<?= old('title') ?>"
                           placeholder="Descreva a tarefa brevemente..." required>
                </div>

                <!-- Description - full width -->
                <div class="form-group form-full">
                    <label for="description">Descrição</label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Detalhes, contexto, critérios de aceite..."><?= old('description') ?></textarea>
                </div>

                <!-- Project -->
                <div class="form-group">
                    <label for="project_id">Projeto</label>
                    <select id="project_id" name="project_id">
                        <option value="">Sem projeto (tarefa avulsa)</option>
                        <?php foreach ($projects as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= old('project_id') == $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Assigned to -->
                <div class="form-group">
                    <label for="assigned_to">Responsável</label>
                    <select id="assigned_to" name="assigned_to">
                        <option value="">Não atribuído</option>
                        <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= old('assigned_to') == $u['id'] ? 'selected' : '' ?>>
                            <?= esc($u['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status">Status <span class="required">*</span></label>
                    <select id="status" name="status" required>
                        <?php foreach (['backlog'=>'Backlog','todo'=>'A fazer','in_progress'=>'Em progresso','review'=>'Revisão','done'=>'Concluído'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= old('status', 'todo') === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Priority -->
                <div class="form-group">
                    <label for="priority">Prioridade <span class="required">*</span></label>
                    <select id="priority" name="priority" required>
                        <?php foreach (['low'=>'Baixa','medium'=>'Média','high'=>'Alta','critical'=>'Crítica'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= old('priority', 'medium') === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Due date -->
                <div class="form-group">
                    <label for="due_date">Data de Vencimento</label>
                    <input type="date" id="due_date" name="due_date" value="<?= old('due_date') ?>">
                </div>

                <!-- Estimated hours -->
                <div class="form-group">
                    <label for="estimated_hours">Horas Estimadas</label>
                    <input type="number" id="estimated_hours" name="estimated_hours"
                           value="<?= old('estimated_hours') ?>"
                           placeholder="Ex: 4.5" step="0.5" min="0">
                </div>

                <!-- Tags - full width -->
                <div class="form-group form-full">
                    <label>Tags</label>
                    <div class="tags-checkboxes">
                        <?php foreach ($tags as $tag): ?>
                        <label class="tag-check" style="--tag-color:<?= $tag['color'] ?>">
                            <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>">
                            <span><?= esc($tag['name']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('tasks') ?>" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Salvar Tarefa
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
