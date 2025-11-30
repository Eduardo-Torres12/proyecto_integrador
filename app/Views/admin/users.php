<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Usuarios</h3>
<?php if(session()->getFlashdata('message')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('message')) ?></div>
<?php endif; ?>

<table class="table">
  <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($users as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= esc($u['username']) ?></td>
      <td><?= esc($u['email']) ?></td>
      <td><?= esc($u['role']) ?></td>
      <td>
        <a href="<?= site_url('admin/gallery/' . $u['id']) ?>" class="btn btn-sm btn-primary">Galería</a>
        <a href="<?= site_url('admin/user/delete/' . $u['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Borrar usuario?')">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>
