<?= $this->include('landing-page/layout/header') ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-4 mb-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-4">
            <h1 class="display-2 text-primary mb-4 animated slideInDown">Detail Produk</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="/produk">Produk</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Vinyl Motif Kayu Natural</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Product Detail Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Product Images -->
                <div class="col-lg-5 wow slideInUp" data-wow-delay="0.1s">
                    <div class="position-relative overflow-hidden mb-4 border rounded shadow-sm bg-white">
                        <img class="img-fluid w-100" src="/img/vinyl1.jpg" alt="Product Image" id="mainImage" style="min-height: 400px; object-fit: cover;">
                    </div>
                    <div class="d-flex overflow-auto pb-2">
                        <img class="img-fluid border rounded me-3 product-thumbnail active" src="/img/vinyl1.jpg" style="width: 80px; height: 80px; object-fit: cover;">
                        <img class="img-fluid border rounded me-3 product-thumbnail" src="/img/vinyl2.jpg" style="width: 80px; height: 80px; object-fit: cover;">
                        <img class="img-fluid border rounded me-3 product-thumbnail" src="/img/vinyl3.jpg" style="width: 80px; height: 80px; object-fit: cover;">
                        <img class="img-fluid border rounded me-3 product-thumbnail" src="/img/project-1.jpg" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-7 wow slideInUp" data-wow-delay="0.3s">
                    <h1 class="mb-2 display-5">Vinyl Motif Kayu Natural</h1>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="text-warning me-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-alt"></i>
                        </div>
                        <small class="text-muted">(99 Ulasan)</small>
                        <span class="mx-3 text-muted">|</span>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Stok Tersedia</span>
                    </div>

                    <h3 class="mb-4 text-primary fw-bold">Rp 135.000 <span class="text-muted fw-normal fs-6">/ m2</span></h3>
                    
                    <p class="mb-4 text-secondary lh-lg">Hadirkan nuansa alami dan hangat di rumah Anda dengan Lantai Vinyl Motif Kayu Natural. Dibuat dengan teknologi mutakhir yang menghasilkan tekstur kayu realistis namun dengan ketahanan yang jauh lebih baik daripada kayu asli. Sangat cocok untuk ruang tamu, kamar tidur, hingga area dapur kering.</p>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center p-3 border rounded bg-light">
                                <div class="feature-icon-box bg-primary rounded-circle me-3">
                                    <i class="fa fa-water text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Fitur Unggulan</small>
                                    <h6 class="mb-0">100% Tahan Air</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center p-3 border rounded bg-light">
                                <div class="feature-icon-box bg-primary rounded-circle me-3">
                                    <i class="fa fa-bug text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Perlindungan</small>
                                    <h6 class="mb-0">Anti Rayap</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center p-3 border rounded bg-light">
                                <div class="feature-icon-box bg-primary rounded-circle me-3">
                                    <i class="fa fa-layer-group text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Ketahanan</small>
                                    <h6 class="mb-0">Wear Layer 0.3mm</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center p-3 border rounded bg-light">
                                <div class="feature-icon-box bg-primary rounded-circle me-3">
                                    <i class="fa fa-tools text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Instalasi</small>
                                    <h6 class="mb-0">Pemasangan Mudah</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20Vinyl%20Motif%20Kayu%20Natural" class="btn btn-primary rounded-pill py-3 px-5 shadow-sm" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i> Pesan Sekarang
                        </a>
                        <a href="#" class="btn btn-outline-dark rounded-pill py-3 px-5 shadow-sm">
                            <i class="fa fa-download me-2"></i> Unduh Katalog
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tabs Section -->
            <div class="row mt-5 pt-5 wow fadeInUp" data-wow-delay="0.1s">
                <div class="col-12">
                    <div class="bg-light rounded p-4 p-sm-5 shadow-sm">
                        <ul class="nav nav-pills product-detail-nav mb-4 justify-content-center border-bottom pb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill px-4 mx-2" id="pills-desc-tab" data-bs-toggle="pill" data-bs-target="#pills-desc" type="button" role="tab">Deskripsi</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill px-4 mx-2" id="pills-spec-tab" data-bs-toggle="pill" data-bs-target="#pills-spec" type="button" role="tab">Spesifikasi</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill px-4 mx-2" id="pills-review-tab" data-bs-toggle="pill" data-bs-target="#pills-review" type="button" role="tab">Ulasan (3)</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <!-- Deskripsi -->
                            <div class="tab-pane fade show active" id="pills-desc" role="tabpanel">
                                <h4 class="mb-4">Deskripsi Lengkap</h4>
                                <p class="mb-3">Lantai Vinyl Motif Kayu Natural adalah solusi lantai modern yang menggabungkan keindahan estetika kayu alami dengan kepraktisan material sintetis (PVC). Produk ini dirancang khusus untuk memenuhi kebutuhan hunian masa kini yang mengutamakan durabilitas dan kemudahan perawatan.</p>
                                <p class="mb-3">Keunggulan utama produk ini adalah ketahanannya terhadap air (waterproof), sehingga aman dipasang di area yang cenderung lembap seperti dapur. Selain itu, bahan dasarnya tidak disukai rayap, menjadikannya investasi jangka panjang yang lebih aman dibandingkan parket kayu solid.</p>
                                <p>Permukaannya dilapisi dengan UV Coating dan Wear Layer setebal 0.3mm yang melindungi dari goresan ringan akibat pergeseran furnitur atau aktivitas sehari-hari. Teksturnya yang sedikit timbul (embossed) memberikan sensasi pijakan yang nyaman dan tidak licin.</p>
                            </div>
                            
                            <!-- Spesifikasi -->
                            <div class="tab-pane fade" id="pills-spec" role="tabpanel">
                                <h4 class="mb-4">Data Teknis</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold text-muted">Jenis Material</td>
                                                    <td>Virgin PVC (Polyvinyl Chloride)</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold text-muted">Ketebalan Total</td>
                                                    <td>3.0 mm</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold text-muted">Wear Layer</td>
                                                    <td>0.3 mm (Anti Gores Standard)</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold text-muted">Ukuran Plank</td>
                                                    <td>152.4 mm x 914.4 mm</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold text-muted">Isi Per Box</td>
                                                    <td>24 Planks (3.34 m2)</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold text-muted">Sistem Pasang</td>
                                                    <td>Dry Back (Lem)</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold text-muted">Tekstur</td>
                                                    <td>Embossed Wood Grain</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold text-muted">Garansi</td>
                                                    <td>10 Tahun (Struktur)</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Review -->
                            <div class="tab-pane fade" id="pills-review" role="tabpanel">
                                <h4 class="mb-4">Ulasan Pelanggan</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="d-flex p-3 border rounded bg-white h-100">
                                            <img src="/img/team-1.jpg" class="img-fluid rounded-circle me-3" style="width: 50px; height: 50px;">
                                            <div>
                                                <h6 class="mb-1">Budi Santoso</h6>
                                                <div class="text-warning mb-2 small">
                                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                                </div>
                                                <p class="mb-0 text-muted small">Barangnya bagus banget, motif kayunya kelihatan asli. Pemasangan dari tim CV. Dinamika juga rapi dan cepat.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex p-3 border rounded bg-white h-100">
                                            <img src="/img/team-2.jpg" class="img-fluid rounded-circle me-3" style="width: 50px; height: 50px;">
                                            <div>
                                                <h6 class="mb-1">Siti Aminah</h6>
                                                <div class="text-warning mb-2 small">
                                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                                </div>
                                                <p class="mb-0 text-muted small">Kamar jadi kerasa lebih hangat dan mewah. Pengiriman cepat dan packing aman.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div class="row mt-5 pt-5 wow fadeInUp" data-wow-delay="0.1s">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Produk Lainnya</h2>
                    <p class="text-muted">Mungkin Anda juga tertarik dengan produk ini</p>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100 border">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/vinyl2.jpg" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-1">SPC Stone Grey</h5>
                            <small class="text-muted d-block mb-3">SPC Flooring</small>
                            <a href="/produk/detail" class="btn btn-primary rounded-pill px-4 btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100 border">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/vinyl3.jpg" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-1">Vinyl Dark Walnut</h5>
                            <small class="text-muted d-block mb-3">Vinyl Plank</small>
                            <a href="/produk/detail" class="btn btn-primary rounded-pill px-4 btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100 border">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/project-5.jpg" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-1">List Plint 10cm</h5>
                            <small class="text-muted d-block mb-3">Aksesoris</small>
                            <a href="/produk/detail" class="btn btn-primary rounded-pill px-4 btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100 border">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/project-2.jpg" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="p-4 text-center">
                            <h5 class="mb-1">Jasa Pasang</h5>
                            <small class="text-muted d-block mb-3">Layanan</small>
                            <a href="/produk/detail" class="btn btn-primary rounded-pill px-4 btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Product Detail End -->

<?= $this->include('landing-page/layout/footer') ?>