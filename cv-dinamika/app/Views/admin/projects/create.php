<?= $this->extend('admin/layout-admin/template') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-body">
        <form action="/admin/projects/store" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label>Judul Proyek</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" placeholder="Contoh: Interior, Kitchen Set">
            </div>

            <div class="mb-3">
                <label>Nama Klien</label>
                <input type="text" name="client_name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Gambar</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/admin/projects" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>