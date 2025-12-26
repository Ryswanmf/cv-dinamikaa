<?= $this->extend('admin/layout-admin/template') ?>

<?= $this->section('content') ?>
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-box"></i> Total Produk</h5>
                    <h3>150</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-shopping-cart"></i> Pesanan Bulan Ini</h5>
                    <h3>45</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-users"></i> Pelanggan Aktif</h5>
                    <h3>320</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-dollar-sign"></i> Pendapatan Bulan Ini</h5>
                    <h3>Rp 2.5M</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Pesanan Terbaru</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#001</td>
                        <td>John Doe</td>
                        <td>Vinyl Motif Kayu</td>
                        <td><span class="badge bg-success">Selesai</span></td>
                        <td>2023-10-01</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<?= $this->endSection() ?>