<div class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="widget">
                    <h3>Alamat</h3>
                    <address> Desa Clarak, Kec. Leces, Kab. Probolinggo, Jawa Timur.</address>
                    <ul class="list-unstyled links mb-4">
                        <li><a target="_blank" href="<?= "https://wa.me/$informasi->no_telepon" ?>"><?= $informasi->no_telepon ?></a></li>
                        <li><a><?= $informasi->email ?></a></li>
                    </ul>
                </div>
                <div class="widget">
                    <ul class="list-unstyled social">
                        <li><a href="#"><span class="icon-instagram"></span></a></li>
                        <li><a href="#"><span class="icon-facebook"></span></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 mr-auto">
                <div class="widget">
                    <h3>Tentang Kami<span class="text-primary">.</span> </h3>
                    <p>Merupakan lembaga pendidikan yang berkomitmen mencetak generasi muda yang cerdas, berakhlak mulia, dan berdaya saing tinggi.</p>
                </div>

            </div>
            <div class="col-lg-2 ml-auto">
                <div class="widget">
                    <h3>Link</h3>
                    <ul class="list-unstyled float-left links">
                        <li><a href="<?= base_url('profil/beranda'); ?>">Beranda</a></li>
                        <li><a href="<?= base_url('profil/tentang'); ?>">Tentang</a></li>
                        <li><a href="<?= base_url('profil/visimisi'); ?>">Visi & Misi</a></li>
                        <li><a href="<?= base_url('profil/galeri'); ?>">Galeri</a></li>
                        <li><a href="<?= base_url('profil/alamat'); ?>">Alamat</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="widget">
                    <h3>Galeri</h3>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1646.940798552306!2d113.2380677853075!3d-7.825983673794711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd652e0199e1dff%3A0x75a9f2e0f8374c42!2sPondok%20Pesantren%20Hidayatul%20Islam%20Desa%20Clarak%20Leces!5e1!3m2!1sid!2sid!4v1754752642116!5m2!1sid!2sid" style="border:0; width: 100%; height: 200px;" class="rounded shadow" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 text-center">
                <p>&copy;Copyright <script>
                        document.write(new Date().getFullYear());
                    </script> MTS Hidayatul Islam
                    <br>
                    Design By: <a href="instagram.com/ubil_blaugrana" target="_blank" style=";">Mu'Tashim Billah</a>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="overlayer"></div>
<div class="loader">
    <div class="spinner-border" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>