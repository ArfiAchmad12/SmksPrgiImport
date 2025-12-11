<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>{{$profile_madrasah->nama}} | SMKS PGRI BANDUNG</title>
  <meta name="description"
    content="Website resmi {{$profile_madrasah->nama}}. Informasi profil sekolah, berita terbaru, PPDB online, ekstrakurikuler, guru dan tenaga kependidikan.">
  <meta name="keywords"
    content="SMK PGRI Bandung, SMKS PGRI Bandung, sekolah vokasi, PPDB, ekstrakurikuler, guru, siswa, pendidikan Bandung">
  <meta name="robots" content="index, follow">

  <!-- Open Graph untuk tampilan di sosial media -->
  <meta property="og:title" content="{{$profile_madrasah->nama}} | SMKS PGRI BANDUNG">
  <meta property="og:description"
    content="Website resmi {{$profile_madrasah->nama}}. Temukan informasi seputar sekolah, berita terbaru, PPDB online, dan kegiatan siswa.">
  <meta property="og:image" content="{{URL::to('/')}}/logo_madrasah/{{$profile_madrasah->logo}}">
  <meta property="og:url" content="https://www.smks-pgri-bandung.sch.id/">
  <meta property="og:type" content="website">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    .deskripsi-eskul {
      text-align: justify;
      line-height: 1.6;
    }

    /* Foto Guru & Tenaga Kependidikan seragam */
    #gtk .member img {
      width: 300px;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
      margin: 0 auto;
      display: block;
    }

    /* Berita Terbaru gambar seragam */
    #berita .testimonial-img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 6px;
      display: block;
      margin: 0 auto;
    }

    /* Navigasi panah Owl Carousel */
    #berita .owl-nav,
    #gtk .owl-nav {
      position: absolute;
      top: 40%;
      width: 100%;
      display: flex;
      justify-content: space-between;
      pointer-events: none;
    }

    #berita .owl-nav button,
    #gtk .owl-nav button {
      background: rgba(0, 0, 0, 0.35);
      color: #fff !important;
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      font-size: 22px !important;
      pointer-events: all;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: 0.3s ease;
    }

    #berita .owl-nav button:hover,
    #gtk .owl-nav button:hover {
      background: #007bff;
      color: #fff !important;
      transform: scale(1.1);
    }

    /* Ekstrakulikuler gambar seragam */
    #ekstrakulikuler img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 8px;
      display: block;
      margin: 0 auto;
    }
  </style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

      <a class="navbar-brand mr-auto" href="#">
        <img src="{{URL::to('/')}}/logo_madrasah/{{$profile_madrasah->logo}}" width="30" height="30"
          class="d-inline-block align-top" alt="" loading="lazy">
        {{$profile_madrasah->nama}}
      </a>

      <nav class="nav-menu d-none d-lg-block">
        <ul>
          <li class="active"><a href="#hero">Home</a></li>
          <li><a href="#berita">Berita</a></li>
          <li class="drop-down"><a href="#">Profile</a>
            <ul>
              <li><a href="#profile_madrasah">Profile Sekolah</a></li>
              <li><a href="#ekstrakulikuler">Ekstrakulikuler</a></li>
              <li><a href="#gtk">Guru & Tenaga Kependidikan</a></li>
              <li><a href="#gtk">Pencapain</a></li>
            </ul>
          </li>
          <li class="drop-down"><a href="">PPDB Online</a>
            <ul>
              <li><a href="#informasi_pendaftaran">Informasi Pendaftaran</a></li>
              @if ($informasi_pendaftaran->status==1)
              <li><a href="{{ route('ppdb') }}" target="_blank">Daftar Sekarang</a></li>
              @endif
            </ul>
          </li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="{{ route('login') }}">Login</a></li>
        </ul>
      </nav><!-- .nav-menu -->

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container">
      <div class="row">
        <div
          class="col-lg-6 pt-5 pt-lg-0 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <h1>Selamat Datang</h1>

          @if ($informasi_pendaftaran->status==1)
          <h2>Di Website {{$profile_madrasah->nama}}, untuk pendaftaran peserta didik baru silahkan klik tombol daftar
            dibawah.</h2>
          <div class="d-flex">
            <a href="{{ route('ppdb') }}" class="btn-get-started scrollto" target="_blank">Daftar
              Sekarang</a>
            <a href="#informasi_pendaftaran" class="btn-watch-video scrollto">Informasi Pendaftaran <i
                class="icofont-info-circle"></i></a>
          </div>
          @else
          <h2>Di Website {{$profile_madrasah->nama}}, pendaftaran peserta didik baru <span
              class="badge badge-danger">Telah Ditutup</span> sampai jumpa pada PPDB tahun depan.</h2>
          @endif
        </div>
        <div class="col-lg-6 order-1 order-lg-2 hero-img">
          <img src="assets/img/hero-img.png" class="img-fluid animated" alt="">
        </div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">
    <!-- ======= Berita Section ======= -->
    <section id="berita" class="testimonials section-bg">
      <div class="container">

        <div class="section-title">
          <span>Berita Terbaru</span>
          <h2>Berita Terbaru</h2>
          <!-- ubah: hilangkan target="_blank" -->
          <p><a href="/home/berita">Lihat semua berita....</a></p>
        </div>

        <div class="owl-carousel testimonials-carousel">
          @foreach($berita_terbaru as $berita)
          <div class="panel panel-default px-2">
            <div class="panel-heading post-thumb">
              <img src="{{URL::to('/')}}/foto_berita/{{$berita->foto}}" class="testimonial-img" alt="">
            </div>
            <div class="panel-body post-body-berita">
              <h5><b>{{$berita->judul}}</b></h5>
              <h6>{{$berita->penulis}} - {{$berita->created_at->diffForHumans()}}</h6>
              <!-- ubah: hilangkan target="_blank" -->
              <a href="/home/berita/{{$berita->id}}">Baca selengkapnya</a>
              <p>
                {!!substr($berita->deskripsi, 0, 220)!!}.....
              </p>
            </div>
          </div>
          @endforeach
        </div>

      </div>
    </section>
    <!-- End Berita Section -->

    <!-- ======= Profile Madrasah Section ======= -->
    <section id="profile_madrasah" class="about">
      <div class="container">

        <div class="row">
          <div class="col-lg-6">
            <img src="{{URL::to('/')}}/gambar_profile/{{$profile_madrasah->gambar}}" class="img-fluid" alt="">
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0 content">
            <h3>Profil Sekolah</h3>
            <p style="white-space: pre-line; text-align: justify;">
              {{$profile_madrasah->deskripsi}}
            </p>
          </div>
        </div>

      </div>
    </section><!-- End Profile Madrasah Section -->

    <!-- ======= Ekstrakulikuler Section ======= -->
    <section id="ekstrakulikuler" class="services section-bg">
      <div class="container">

        <div class="section-title">
          <span>Ekstrakulikuler</span>
          <h2>Ekstrakulikuler</h2>
          <p>Untuk mengembangkan minat dan bakat siswa di {{$profile_madrasah->nama}} terdapat beberapa kegiatan
            ekstrakulikuler, diantaranya :</p>
        </div>

        <div class="row">
          @foreach($ekstrakulikuler as $data_ekskul)
          <div class="col-lg-4 col-md-6 d-flex mt-0 mt-md-0">
            <div class="bg-white">
              <img src="{{URL::to('/')}}/foto_ekstrakulikuler/{{$data_ekskul->foto}}" class="card-img-top w-80" alt="...">
              <div class="container mt-2">
                <h4><a href="">{{$data_ekskul->nama}}</a></h4>
                <p class="deskripsi-eskul">{{$data_ekskul->deskripsi}}</p>
              </div>
            </div>
          </div>
          @endforeach
        </div>

      </div>
    </section><!-- End Ekstrakulikuler Section -->

    <!-- ======= Team Section ======= -->
    <section id="gtk" class="team section-bg">
      <div class="container">

        <div class="section-title">
          <span>Guru & Tenaga Kependidikan</span>
          <h2>Guru & Tenaga Kependidikan</h2>
        </div>

        <!-- Dibuat seperti Berita Terbaru (Owl Carousel) -->
        <div class="owl-carousel gtk-carousel">
          @foreach($gurutendik as $gtk)
          <div class="member p-3 bg-white">
            <img src="{{URL::to('/')}}/foto_gurutendik/{{$gtk->foto}}" alt="">
            <h4>{{$gtk->nama}}</h4>
            <span>{{$gtk->jabatan}}</span>
            <p>{{$gtk->motto}}</p>
            <div class="social">
              <a><i class="icofont-twitter"></i> {{$gtk->twitter}}</a><br>
              <a><i class="icofont-facebook"></i> {{$gtk->facebook}}</a><br>
              <a><i class="icofont-instagram"></i> {{$gtk->instagram}}</a>
            </div>
          </div>
          @endforeach
        </div>

      </div>
    </section><!-- End Team Section -->

    <!-- ======= Informasi Pendaftaran Section ======= -->
    <section id="informasi_pendaftaran" class="about">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <img src="{{URL::to('/')}}/gambar_pendaftaran/{{$informasi_pendaftaran->gambar}}" class="img-fluid" alt="">
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0 content">
            <h3>Informasi Pendaftaran</h3>
            <p style="white-space: pre-line; text-align: justify;">
              {!! $informasi_pendaftaran->deskripsi !!}
            </p>

            @if ($informasi_pendaftaran->status==1)
            <a href="{{ route('ppdb') }}" class="btn btn-success" target="_blank">Daftar Sekarang</a>
            @else
            <a class="btn btn-danger disabled" aria-disabled="true">Pendaftaran Telah Ditutup</a>
            @endif
          </div>
        </div>
      </div>
    </section><!-- End Informasi Pendaftaran Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">

        <div class="section-title">
          <span>Contact</span>
          <h2>Contact</h2>
          <p>Untuk informasi lebih lanjut, bisa menghubungi contact berikut</p>
        </div>

        <div class="row">

          <div class="col-lg-5 d-flex align-items-stretch">
            <div class="info">
              <div class="email">
                <i class="icofont-envelope"></i>
                <h4>Email:</h4>
                <p>{{$contact->email}}</p>
              </div>

              <div class="phone">
                <i class="icofont-phone"></i>
                <h4>Telpon/HP:</h4>
                <p>{{$contact->telpon}}</p>
              </div>

              <div class="phone">
                <i class="icofont-instagram"></i>
                <h4>Instagram:</h4>
                <p>{{$contact->instagram}}</p>
              </div>

              <div class="phone">
                <i class="icofont-facebook"></i>
                <h4>Facebook:</h4>
                <p>{{$contact->facebook}}</p>
              </div>

              <div class="phone">
                <i class="icofont-twitter"></i>
                <h4>Twitter:</h4>
                <p>{{$contact->twitter}}</p>
              </div>
            </div>
          </div>

          <div class="col-lg-7 d-flex align-items-stretch">
            <div class="info">
              <div class="address">
                <i class="icofont-google-map"></i>
                <h4>Alamat:</h4>
                <p>{{$contact->alamat}}</p>
              </div>
              <!-- Peta Google Maps SMK PGRI Bandung -->
              <iframe
                src="https://www.google.com/maps?q=-6.958835847253712,107.6522633671533&hl=id&z=18&output=embed"
                frameborder="0" style="border:0; width: 100%; height: 290px;" allowfullscreen></iframe>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="container footer-bottom clearfix">
<!-- Tahun footer statis -->
<div class="copyright">
  SMKPGRIBANDUNG | <strong><span>2020</span></strong>. All Rights Reserved
</div>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/waypoints/jquery.waypoints.min.js"></script>
  <script src="assets/vendor/counterup/counterup.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/venobox/venobox.min.js"></script>
  <script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <!-- Init Owl Carousel untuk Berita & GTK -->
  <script>
    $(document).ready(function () {
      $(".testimonials-carousel").owlCarousel({
        autoplay: true,
        dots: true,
        loop: true,
        margin: 10,
        nav: true,
        navText: [
          "<i class='icofont-simple-left'></i>",
          "<i class='icofont-simple-right'></i>"
        ],
        responsive: {
          0: { items: 1 },
          768: { items: 2 },
          992: { items: 3 }
        }
      });

      $(".gtk-carousel").owlCarousel({
        autoplay: true,
        dots: true,
        loop: true,
        margin: 20,
        nav: true,
        navText: [
          "<i class='icofont-simple-left'></i>",
          "<i class='icofont-simple-right'></i>"
        ],
        responsive: {
          0: { items: 1 },
          768: { items: 2 },
          992: { items: 3 } <!-- ✅ diubah jadi 3, sebelumnya 2 -->
        }
      });
    });
  </script>

</body>

</html>
