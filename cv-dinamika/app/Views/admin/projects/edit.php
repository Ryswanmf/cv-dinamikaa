<?= $this->extend('admin/layout-admin/template') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-body">
        <form action="/admin/projects/update/<?= $project['id'] ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label>Judul Proyek</label>
                <input type="text" name="title" class="form-control" value="<?= $project['title'] ?>" required>
            </div>
            
            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" value="<?= $project['category'] ?>">
            </div>

            <div class="mb-3">
                <label>Nama Klien</label>
                <input type="text" name="client_name" class="form-control" value="<?= $project['client_name'] ?>">
            </div>

            <div class="mb-3">
                <label>Gambar (Biarkan kosong jika tidak diganti)</label>
                <input type="file" name="image" class="form-control">
                <?php if($project['image']): ?>
                    <img src="/uploads/projects/<?= $project['image'] ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"><?= $project['description'] ?></textarea>
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="/admin/projects" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>