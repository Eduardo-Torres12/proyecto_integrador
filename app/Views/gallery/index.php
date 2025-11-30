<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Mi galería</h3>
</div>

<div class="card mb-3">
  <div class="card-body">
    <?php if(session()->getFlashdata('message')): ?>
      <div class="alert alert-success"><?= esc(session()->getFlashdata('message')) ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('upload') ?>" method="post" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
      <?= csrf_field() ?>
      <input type="file" id="imageInput" name="imagen" class="form-control" accept="image/*" required>
      <button class="btn btn-primary">Subir</button>
    </form>

    <img id="preview" alt="Previsualización" style="margin-top:12px;max-width:200px" />
  </div>
</div>

<div class="row g-3">
<?php foreach ($images as $img): ?>
    <div class="col-6 col-md-3">
      <div class="card shadow-sm">
        <img src="<?= base_url('uploads/' . $img) ?>" class="card-img-top" alt="Imagen">
        <div class="card-body text-center">
          <a href="<?= site_url('delete/' . urlencode($img)) ?>" class="btn btn-danger btn-sm">Eliminar</a>
        </div>
      </div>
    </div>
<?php endforeach; ?>
</div>

<?= $this->endSection() ?>
