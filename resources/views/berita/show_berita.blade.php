<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{$berita->judul}} | SMKS PGRI BANDUNG</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero {
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 70vh;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.6);
    }
    .hero .container {
      position: relative;
      z-index: 2;
    }
    /* Tambahan supaya deskripsi justify */
    .berita-deskripsi {
      text-align: justify;
      line-height: 1.8;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>

<!-- ======= Navbar ======= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-warning" href="https://smkpgribandung.sch.id/">SMKS PGRI BANDUNG</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="https://smkpgribandung.sch.id/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="https://smkpgribandung.sch.id/login">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- End Navbar -->

<!-- ======= Hero Section ======= -->
<section class="hero d-flex align-items-center justify-content-center text-center text-light" 
  style="background-image: url('{{ URL::to('/') }}/foto_berita/{{ $berita->foto }}'); margin-top:56px;">
  <div class="container">
    <h1 class="display-5 fw-bold">{{$berita->judul}}</h1>
    <p class="lead">Ditulis oleh {{$berita->penulis}} • {{$berita->created_at->format('d M Y')}}</p>
  </div>
</section>
<!-- End Hero -->

<!-- ======= Berita Details Section ======= -->
<section id="portfolio-details" class="portfolio-details py-5">
  <div class="container">

    <div class="row g-4">
      <!-- Gambar Berita -->
      <div class="col-lg-7">
        <div class="card border-0 shadow-lg rounded-3">
          <img src="{{ URL::to('/') }}/foto_berita/{{ $berita->foto }}" 
               class="card-img-top rounded-top" alt="Gambar Berita">
        </div>
      </div>

      <!-- Info Berita -->
      <div class="col-lg-5">
        <div class="card border-0 shadow-lg p-4 rounded-3">
          <h3 class="fw-bold mb-3">Informasi Berita</h3>
          <ul class="list-unstyled">
            <li><strong>Judul:</strong> {{$berita->judul}}</li>
            <li><strong>Penulis:</strong> {{$berita->penulis}}</li>
            <li><strong>Diposting:</strong> {{$berita->created_at->format('d M Y, H:i')}}</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Deskripsi Berita -->
    <div class="portfolio-description mt-5">
      <h2 class="fw-bold mb-3">{{$berita->judul}}</h2>
      <div class="berita-deskripsi">
        {!! $berita->deskripsi !!}
      </div>

      <!-- Tombol kembali -->
      <div class="mt-4">
        <a href="https://smkpgribandung.sch.id/" class="btn btn-warning px-4 py-2 shadow-sm rounded-pill">
          ← Kembali ke Beranda
        </a>
      </div>
    </div>
  </div>
</section>
<!-- End Berita Details Section -->

<!-- ======= Footer ======= -->
<footer class="bg-dark text-light text-center py-4 mt-5">
  <div class="container">
    <p class="mb-1">&copy; {{ date('Y') }} SMKS PGRI BANDUNG. All Rights Reserved.</p>
    <small>Dibuat dengan ❤️ untuk pendidikan</small>
  </div>
</footer>
<!-- End Footer -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
