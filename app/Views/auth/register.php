<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-3">Registro</h4>

        <?php if(isset($validation)): ?>
          <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
        <?php endif; ?>

        <form action="<?= site_url('doRegister') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3"><label>Nombre</label><input name="username" class="form-control" value="<?= old('username') ?>" required></div>
          <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" value="<?= old('email') ?>" required></div>
          <div class="mb-3"><label>Contraseña</label><input name="password" type="password" class="form-control" required></div>
          <div class="mb-3"><label>Confirmar</label><input name="pass_confirm" type="password" class="form-control" required></div>
          <button class="btn btn-success">Crear cuenta</button>
        </form>

      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
