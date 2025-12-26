        <!-- Sidebar -->
        <nav class="sidebar p-3" style="width: 250px;">
            <h4 class="text-center mb-4">CV Dinamika Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="/admin" class="nav-link <?= uri_string() == 'admin' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/projects" class="nav-link <?= strpos(uri_string(), 'admin/projects') !== false ? 'active' : '' ?>"><i class="fas fa-box me-2"></i>Proyek / Portofolio</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="#" class="nav-link"><i class="fas fa-shopping-cart me-2"></i>Pesanan</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="#" class="nav-link"><i class="fas fa-users me-2"></i>Pelanggan</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="#" class="nav-link"><i class="fas fa-chart-line me-2"></i>Laporan</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/admin/settings" class="nav-link <?= strpos(uri_string(), 'admin/settings') !== false ? 'active' : '' ?>"><i class="fas fa-cog me-2"></i>Pengaturan</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="/" class="nav-link"><i class="fas fa-home me-2"></i>Kembali ke Situs</a>
                </li>
            </ul>
        </nav>