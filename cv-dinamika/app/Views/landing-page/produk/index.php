<?= $this->include('landing-page/layout/header') ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-4 mb-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-4">
            <h1 class="display-2 text-primary mb-4 animated slideInDown">Produk Kami</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Produk</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Product Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center wow fadeIn" data-wow-delay="0.1s">
                <h1 class="mb-5">Koleksi <span class="text-uppercase text-primary bg-light px-2">Terbaik</span></h1>
            </div>
            
            <!-- Category Filter (Optional Visual Only) -->
            <div class="row g-4 mb-5 wow fadeIn" data-wow-delay="0.3s">
                <div class="col-12 text-center">
                    <ul class="list-inline">
                        <li class="list-inline-item m-1"><a href="#" class="btn btn-primary active">Semua</a></li>
                        <li class="list-inline-item m-1"><a href="#" class="btn btn-outline-primary">Lantai Vinyl</a></li>
                        <li class="list-inline-item m-1"><a href="#" class="btn btn-outline-primary">Lantai SPC</a></li>
                        <li class="list-inline-item m-1"><a href="#" class="btn btn-outline-primary">Aksesoris</a></li>
                    </ul>
                </div>
            </div>

            <div class="row g-4">
                <!-- Product Item 1 -->
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/vinyl1.jpg" alt="Vinyl Wood Series" style="height: 250px; object-fit: cover;">
                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">Best Seller</div>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-primary"><i class="fa fa-tag me-2"></i>Vinyl Flooring</small>
                                <small class="text-muted"><i class="fa fa-star text-warning me-1"></i>4.9</small>
                            </div>
                            <h4 class="d-block h5 mb-2">Vinyl Motif Kayu Natural</h4>
                            <p class="text-muted mb-4">Tampilan serat kayu alami yang hangat, tahan air, dan anti rayap. Cocok untuk ruang keluarga.</p>
                            <div class="d-flex border-top pt-3">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>3mm</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-layer-group text-primary me-2"></i>Wear Layer 0.3</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-check text-primary me-2"></i>Ready</small>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="/produk/detail" class="btn btn-primary w-100 rounded-pill">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Item 2 -->
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/vinyl2.jpg" alt="SPC Flooring" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-primary"><i class="fa fa-tag me-2"></i>SPC Flooring</small>
                                <small class="text-muted"><i class="fa fa-star text-warning me-1"></i>5.0</small>
                            </div>
                            <h4 class="d-block h5 mb-2">SPC Stone Series Grey</h4>
                            <p class="text-muted mb-4">Lantai SPC dengan motif batuan elegan. Lebih kaku, tahan benturan, dan mudah dibersihkan.</p>
                            <div class="d-flex border-top pt-3">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>4mm</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-layer-group text-primary me-2"></i>Click System</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-check text-primary me-2"></i>Ready</small>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="/produk/detail" class="btn btn-primary w-100 rounded-pill">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Item 3 -->
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/vinyl3.jpg" alt="Vinyl Plank" style="height: 250px; object-fit: cover;">
                            <div class="bg-danger rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">Promo</div>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-primary"><i class="fa fa-tag me-2"></i>Vinyl Plank</small>
                                <small class="text-muted"><i class="fa fa-star text-warning me-1"></i>4.8</small>
                            </div>
                            <h4 class="d-block h5 mb-2">Vinyl Dark Walnut</h4>
                            <p class="text-muted mb-4">Nuansa gelap yang mewah untuk interior modern atau industrial. Pemasangan menggunakan lem.</p>
                            <div class="d-flex border-top pt-3">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>3mm</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-layer-group text-primary me-2"></i>Anti Scratch</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-check text-primary me-2"></i>Ready</small>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="/produk/detail" class="btn btn-primary w-100 rounded-pill">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                </div>
                 <!-- Product Item 4 -->
                 <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/project-5.jpg" alt="Accessories" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-primary"><i class="fa fa-tag me-2"></i>Aksesoris</small>
                                <small class="text-muted"><i class="fa fa-star text-warning me-1"></i>4.9</small>
                            </div>
                            <h4 class="d-block h5 mb-2">List Plint Lantai</h4>
                            <p class="text-muted mb-4">Aksesoris wajib untuk mempercantik sudut pertemuan lantai dan dinding. Tersedia berbagai warna.</p>
                            <div class="d-flex border-top pt-3">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i>8cm/10cm</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-layer-group text-primary me-2"></i>PVC/MDF</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-check text-primary me-2"></i>Ready</small>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="/produk/detail" class="btn btn-primary w-100 rounded-pill">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- Product Item 5 -->
                 <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/project-2.jpg" alt="Service" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-primary"><i class="fa fa-tag me-2"></i>Jasa</small>
                                <small class="text-muted"><i class="fa fa-star text-warning me-1"></i>5.0</small>
                            </div>
                            <h4 class="d-block h5 mb-2">Jasa Pemasangan Profesional</h4>
                            <p class="text-muted mb-4">Tim ahli kami siap memasang lantai vinyl atau SPC Anda dengan rapi, cepat, dan bergaransi.</p>
                            <div class="d-flex border-top pt-3">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>Ahli</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-tools text-primary me-2"></i>Lengkap</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-check text-primary me-2"></i>Garansi</small>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="/produk/detail" class="btn btn-primary w-100 rounded-pill">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- Product Item 6 -->
                 <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="product-item bg-light rounded overflow-hidden shadow-sm h-100">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="/img/project-3.jpg" alt="Consultation" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-primary"><i class="fa fa-tag me-2"></i>Layanan</small>
                                <small class="text-muted"><i class="fa fa-star text-warning me-1"></i>5.0</small>
                            </div>
                            <h4 class="d-block h5 mb-2">Survei Lokasi Gratis</h4>
                            <p class="text-muted mb-4">Kami menyediakan layanan survei lokasi untuk pengukuran yang akurat dan konsultasi desain.</p>
                            <div class="d-flex border-top pt-3">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-map-marker-alt text-primary me-2"></i>Jabodetabek</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>Fleksibel</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-check text-primary me-2"></i>Free</small>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="/produk/detail" class="btn btn-primary w-100 rounded-pill">Detail Produk</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Product End -->

<?= $this->include('landing-page/layout/footer') ?>