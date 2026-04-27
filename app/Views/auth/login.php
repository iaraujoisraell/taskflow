<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<h2 class="auth-form-title">Entrar na conta</h2>

<form action="<?= base_url('login') ?>" method="POST" class="auth-form">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="email">E-mail</label>
        <div class="input-wrap">
            <i class="fa-regular fa-envelope input-icon"></i>
            <input type="email" id="email" name="email"
                   value="<?= old('email') ?>"
                   placeholder="seu@email.com" required autofocus>
        </div>
    </div>

    <div class="form-group">
        <label for="password">
            Senha
            <a href="<?= base_url('forgot-password') ?>" class="label-link">Esqueceu?</a>
        </label>
        <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="password" name="password"
                   placeholder="••••••••" required>
            <button type="button" class="input-eye" data-target="password">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="form-check">
        <label>
            <input type="checkbox" name="remember" value="1">
            <span>Lembrar por 30 dias</span>
        </label>
    </div>

    <button type="submit" class="btn btn-primary btn-full">
        <i class="fa-solid fa-right-to-bracket"></i>
        Entrar
    </button>
</form>

<p class="auth-footer">
    Não tem conta?
    <a href="<?= base_url('register') ?>">Cadastre-se grátis</a>
</p>

<?= $this->endSection() ?>
