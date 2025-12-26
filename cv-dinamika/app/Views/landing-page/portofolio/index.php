<?= $this->include('landing-page/layout/header') ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-4 mb-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-4">
            <h1 class="display-2 text-primary mb-4 animated slideInDown">Portofolio</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Portofolio</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Project Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center wow fadeIn" data-wow-delay="0.1s">
                <h1 class="mb-5">Proyek <span class="text-uppercase text-primary bg-light px-2">Kami</span></h1>
            </div>
            <div class="row g-4 portfolio-container">
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeIn" data-wow-delay="0.1s">
                    <div class="project-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="/img/project-1.jpg" alt="">
                        <a class="project-overlay text-decoration-none" href="#!">
                            <h4 class="text-white">Ruang Makan</h4>
                            <small class="text-white">72 Projects</small>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeIn" data-wow-delay="0.3s">
                    <div class="project-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="/img/project-2.jpg" alt="">
                        <a class="project-overlay text-decoration-none" href="#!">
                            <h4 class="text-white">Dapur</h4>
                            <small class="text-white">67 Projects</small>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeIn" data-wow-delay="0.5s">
                    <div class="project-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="/img/project-3.jpg" alt="">
                        <a class="project-overlay text-decoration-none" href="#!">
                            <h4 class="text-white">Kamar</h4>
                            <small class="text-white">53 Projects</small>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeIn" data-wow-delay="0.1s">
                    <div class="project-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="/img/project-4.jpg" alt="">
                        <a class="project-overlay text-decoration-none" href="#!">
                            <h4 class="text-white">Ruang Tamu</h4>
                            <small class="text-white">33 Projects</small>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeIn" data-wow-delay="0.3s">
                    <div class="project-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="/img/project-5.jpg" alt="">
                        <a class="project-overlay text-decoration-none" href="#!">
                            <h4 class="text-white">Furniture</h4>
                            <small class="text-white">87 Projects</small>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeIn" data-wow-delay="0.5s">
                    <div class="project-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="/img/project-6.jpg" alt="">
                        <a class="project-overlay text-decoration-none" href="#!">
                            <h4 class="text-white">Renovasi Ruangan</h4>
                            <small class="text-white">69 Projects</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Project End -->

<?= $this->include('landing-page/layout/footer') ?>