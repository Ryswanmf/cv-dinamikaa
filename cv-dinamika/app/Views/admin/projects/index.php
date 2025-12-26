<?= $this->extend('admin/layout-admin/template') ?>

<?= $this->section('content') ?>

<a href="/admin/projects/create" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Proyek</a>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Klien</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($projects as $p): ?>
                <tr>
                    <td>
                        <?php if($p['image']): ?>
                        <img src="/uploads/projects/<?= $p['image'] ?>" width="80" alt="">
                        <?php endif; ?>
                    </td>
                    <td><?= $p['title'] ?></td>
                    <td><?= $p['category'] ?></td>
                    <td><?= $p['client_name'] ?></td>
                    <td>
                        <a href="/admin/projects/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="/admin/projects/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>