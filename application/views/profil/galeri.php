<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('profil/components/head') ?>
    <style>
        .zoom-hover {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .zoom-hover:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>

<body>
    <!-- NavBar -->
    <?php $this->load->view('profil/components/navbar') ?>
    <!-- End NavBar -->

    <div class="untree_co-hero overlay" style="background-image: url('<?= base_url('assets/images/img-11.jpg') ?>');">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-12">
                    <div class="row justify-content-center ">
                        <div class="col-lg-6 text-center ">
                            <h1 class="mb-4 heading text-white" data-aos="fade-up" data-aos-delay="100">Galeri <br> <span style="color: #20b950ff;">Mts Hidayatul Islam </span></h1>
                            <div class="mb-5 text-white desc mx-auto" data-aos="fade-up" data-aos-delay="200">
                                <p>Momen-momen berharga di MTs Hidayatul Islam Di sini, proses belajar mengajar serta kegiatan lainnya berlangsung menyenangkan dan penuh semangat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section">
        <div class="container">
            <div class="row">
                <?php foreach ($galeri as $item): ?>
                    <div class="col-md-6 col-lg-3 p-3">
                        <a href="<?= base_url("uploads/$item->foto") ?>" class=" item-wrap fancybox mb-4 p-3" data-fancybox="gal" data-aos="fade-up" data-aos-delay="0">
                            <img class="rounded-lg zoom-hover shadow img-fluid" style="object-fit: cover; height: 200px;" src="<?= base_url("uploads/$item->foto") ?>">
                            <p class="mt-3 text-black text-center"><?= $item->deskripsi ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('profil/components/footer') ?>
    <!-- End Footer -->

    <!-- Script -->
    <?php $this->load->view('profil/components/script') ?>
    <!-- End Script -->
</body>

</html>