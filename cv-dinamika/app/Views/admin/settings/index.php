<?= $this->extend('admin/layout-admin/template') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5>Edit Pengaturan Situs</h5>
    </div>
    <div class="card-body">
        <form action="/admin/settings/update" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="site_title" class="form-label">Nama Situs / Perusahaan</label>
                <input type="text" class="form-control" id="site_title" name="site_title" value="<?= $settings['site_title'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label for="site_description" class="form-label">Deskripsi Singkat</label>
                <textarea class="form-control" id="site_description" name="site_description" rows="3"><?= $settings['site_description'] ?? '' ?></textarea>
            </div>

            <hr>
            <h6>Kontak</h6>

            <div class="mb-3">
                <label for="contact_email" class="form-label">Email</label>
                <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?= $settings['contact_email'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label for="contact_phone" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?= $settings['contact_phone'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label for="contact_address" class="form-label">Alamat</label>
                <textarea class="form-control" id="contact_address" name="contact_address" rows="3"><?= $settings['contact_address'] ?? '' ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>