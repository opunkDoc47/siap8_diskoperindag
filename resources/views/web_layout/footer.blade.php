<?php

use Illuminate\Support\Facades\DB;

$site = DB::table('konfigurasi')->first();
?>
    <!-- End #main -->
<script type="text/javascript">
    $(document).ready(function () {
        // Add
        $('.add_cart').click(function () {
            var product_id = $(this).data("productid");
            var product_name = $(this).data("productname");
            var product_price = $(this).data("productprice");
            var quantity = $('#' + product_id).val();
            var pengalihan = $('#' + product_id).val();
            $.ajax({
                url: "{{ asset('/') }}keranjang/tambah",
                method: "POST",
                data: {
                    product_id: product_id,
                    product_name: product_name,
                    product_price: product_price,
                    quantity: quantity,
                    pengalihan: pengalihan
                },
                success: function (data) {
                    window.location.href = "{{ asset('/') }}keranjang";
                }
            });
        });
        // Remove
        $(document).on('click', '.romove_cart', function () {
            var row_id = $(this).attr("id");
            $.ajax({
                url: "{{ asset('/') }}keranjang/hapus",
                method: "POST",
                data: {row_id: row_id},
                success: function (data) {
                    window.location.href = "{{ asset('/') }}keranjang";
                }
            });
        });

    });
</script>
<script>
    $(document).ready(function () {
        $('.owl-carousel').owlCarousel({
            items: 1,
            autoHeight: true,
            loop: false,
            center: true,
            margin: 5,
            callbacks: true,
            URLhashListener: true,
            autoplayHoverPause: true,
            startPosition: 'URLHash'
        });
      // Sembunyikan container bidang saat halaman dimuat
    $('#bidang-container').hide();

    // Jalankan fungsi setiap kali nilai #jenis_berita berubah
    $('#jenis_berita').on('change', function() {
        
        // Cek apakah nilai yang dipilih adalah 'Bidang'
        if ( $(this).val() === 'Bidang' ) {
            // Jika ya, tampilkan container bidang (tanpa animasi)
            $('#bidang-container').show();
        } else {
            // Jika tidak, sembunyikan container bidang (tanpa animasi)
            $('#bidang-container').hide();
        }
    });
    })
</script>
<script>

</script>
<!-- ======= Footer ======= -->
<footer id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6">
                    <div class="footer-info">
                        <h3><img src="{{ asset('upload/image/'.$site->logo) }}" alt="Diskoprindag" width="300"></h3>
                        <div class="pb-3" style="text-align: justify">
                            <?php echo $site->deskripsi ?>
                        </div>
                        <div class="social-links mt-3">
                            <a href="<?php echo $site->facebook ?>" class="facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="<?php echo $site->instagram ?>" class="instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="<?php echo $site->twitter ?>" class="google-plus"><i
                                    class="bx bxl-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 footer-links">
                    <h4>LINK TERKAIT</h4>
                    <ul>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ asset('/') }}">Beranda</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ asset('kontak') }}">Kontak</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ asset('login') }}">Login</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 footer-newsletter">
                    <h4>KONTAK</h4>
                    <p>
                        <strong><?php echo strtoupper($site->namaweb) ?></strong>
                        <br><?php echo nl2br($site->alamat) ?>
                        <br>Email: <?php echo $site->email ?>
                        <br>Telepon: <?php echo $site->telepon ?>
                        <br>HP <i class="fab fa-whatsapp"></i>: <?php echo $site->hp ?>
                        <br>Website: <?php echo $site->website ?>
                    </p>

                    <style type="text/css" media="screen">
                        iframe {
                            width: 100%;
                            height: auto;
                            max-height: 400px;
                        }
                    </style>
                    <div class="kotak"
                         style="border:solid 3px #eee; padding: 10px; border-radius: 5px; background-color: #F5F5F5;">
                        <?php echo $site->google_map ?>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="container">
        <div class="copyright">
            Copyright &copy; <strong><span><?php echo $site->nama_singkat ?></span></strong>. All Rights Reserved
        </div>
    </div>
</footer><!-- End Footer -->
<a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>
<!-- <div id="preloader"></div> -->
<!-- Vendor JS Files -->
<script>
    $(".datepicker").datepicker({
        inline: true,
        changeYear: true,
        changeMonth: true,
        dateFormat: "yy-mm-dd",
        yearRange: "1920:2020"
    });

    $(".tanggal").datepicker({
        inline: true,
        changeYear: true,
        changeMonth: true,
        dateFormat: "dd-mm-yy",
        yearRange: "1920:2020"
    });
  
</script>
<script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('template/assets/vendor/jquery.easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('template/assets/vendor/php-email-form/validate.js') }}"></script>
<script src="{{ asset('template/assets/vendor/venobox/venobox.min.js') }}"></script>
<script src="{{ asset('template/assets/vendor/waypoints/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('template/assets/vendor/counterup/counterup.min.js') }}"></script>
<script src="{{ asset('template/assets/vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('template/assets/vendor/aos/aos.js') }}"></script>
<!-- Template Main JS File -->
<script src="{{ asset('template/assets/js/main.js') }}"></script>
</body>
</html>
