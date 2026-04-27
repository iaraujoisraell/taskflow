<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<h2 class="auth-form-title">Criar conta</h2>

<form action="<?= base_url('register') ?>" method="POST" class="auth-form">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="name">Nome completo</label>
        <div class="input-wrap">
            <i class="fa-regular fa-user input-icon"></i>
            <input type="text" id="name" name="name"
                   value="<?= old('name') ?>"
                   placeholder="João Silva" required autofocus>
        </div>
    </div>

    <div class="form-group">
        <label for="email">E-mail</label>
        <div class="input-wrap">
            <i class="fa-regular fa-envelope input-icon"></i>
            <input type="email" id="email" name="email"
                   value="<?= old('email') ?>"
                   placeholder="seu@email.com" required>
        </div>
    </div>

    <div class="form-group">
        <label for="password">Senha</label>
        <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="password" name="password"
                   placeholder="Mínimo 6 caracteres" required>
            <button type="button" class="input-eye" data-target="password">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="form-group">
        <label for="confirm_password">Confirmar senha</label>
        <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="confirm_password" name="confirm_password"
                   placeholder="Repita a senha" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-full">
        <i class="fa-solid fa-user-plus"></i>
        Criar conta
    </button>
</form>

<p class="auth-footer">
    Já tem conta?
    <a href="<?= base_url('login') ?>">Fazer login</a>
</p>

<?= $this->endSection() ?>
