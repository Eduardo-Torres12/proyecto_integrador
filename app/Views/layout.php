<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Mi Proyecto Integrador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:70px}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url() ?>">Proyecto</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(session()->get('loggedIn')): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('gallery') ?>">Galería</a></li>
          <?php if(session()->get('role') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/users') ?>">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('logout') ?>">Salir</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Iniciar</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('register') ?>">Registro</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <?= $this->renderSection('content') ?>
</div>

</body>
</html>
