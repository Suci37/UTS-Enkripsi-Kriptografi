<?php 
session_start();
if (empty($_SESSION['username'])) {
  echo "<script>
          alert('Anda belum login. Silakan login terlebih dahulu.');
          document.location.href = 'login.php';
        </script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Homepage</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

  <style>
    /* === GLOBAL === */
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom, #ecdacb 0%, #ffffff 50%, #ecdacb 100%);
      background-attachment: fixed;
    }

    /* === NAVBAR TRANSPARAN DENGAN EFEK BLUR === */
    .navbar-1-1.navbar-light {
      background: rgba(255,255,255,0.18) !important;
      backdrop-filter: blur(14px) saturate(120%);
      -webkit-backdrop-filter: blur(14px) saturate(120%);
      border: 1px solid rgba(255,255,255,0.25);
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      padding: 1rem 2rem;
      transition: all 0.3s ease-in-out;
    }

    /* === SPASI ANTAR MENU === */
    .navbar-1-1 .navbar-nav {
      gap: 2.5rem;
    }

    .navbar-1-1 .navbar-nav .nav-link {
      color: #0b2530 !important;
      font-weight: 600;
      letter-spacing: 0.3px;
      transition: color 0.25s ease;
    }

    .navbar-1-1 .navbar-nav .nav-link:hover {
      color: #b26a00 !important;
    }

    /* Menu aktif */
    .navbar-1-1 .navbar-nav .nav-link.active {
      color: #b26a00 !important;
      font-weight: 700;
    }
    .navbar-1-1 .navbar-nav .nav-link.active::after {
      content: "";
      display: block;
      width: 50%;
      height: 2px;
      background-color: #b26a00;
      margin: 4px auto 0 auto;
      border-radius: 2px;
    }

    /* === TOMBOL LOGOUT === */
    .navbar-1-1 .btn-get-started {
      border-radius: 20px;
      padding: 10px 26px;
      font-weight: 500;
    }

    .navbar-1-1 .btn-get-started-blue {
      background-color: #784105ff;
      color: #fff;
      transition: 0.3s;
      border: none;
    }

    .navbar-1-1 .btn-get-started-blue:hover {
      background-color: #7d4500ff;
    }

    /* === KONTEN UTAMA === */
    main {
      padding-top: 110px; /* agar tidak tertutup navbar */
    }

    .hero {
      padding: 4rem 2rem;
    }

    .title-text-big {
      font: 700 3rem/1.3 Poppins, sans-serif;
      color: #243142;
      margin-bottom: 1rem;
    }

    .text-caption {
      font: 300 1rem/1.6 Poppins, sans-serif;
      color: #8B9CAF;
      max-width: 600px;
      margin-bottom: 3rem;
    }

    .hero-right-img {
      max-width: 460px;
      width: 100%;
      height: auto;
    }

    @media (max-width: 991.98px) {
      .navbar-1-1 .navbar-nav {
        gap: 1rem;
      }
      .hero {
        text-align: center;
        padding: 3rem 1.5rem;
      }
      .title-text-big {
        font-size: 2.3rem;
      }
      .text-caption {
        margin-bottom: 2rem;
      }
    }
  </style>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar-1-1 navbar navbar-expand-lg navbar-light">
    <div class="container">
      <div class="me-3">
        Halo <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
      </div>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02"
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="homepage.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
          <li class="nav-item"><a class="nav-link" href="kritik.php">Kritik dan Saran</a></li>
          <li class="nav-item"><a class="nav-link" href="review.php">Review</a></li>
        </ul>
        <div class="d-flex">
          <a class="btn btn-get-started btn-get-started-blue" href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===== KONTEN UTAMA ===== -->
  <main>
    <section class="container-xxl hero">
      <div class="row align-items-center justify-content-between">
        <!-- Kolom Kiri -->
        <div class="col-lg-6">
          <h1 class="title-text-big">
            Tentang <span style="color:#784105ff">Cibs Royal</span>
          </h1>
          <p class="text-caption" style="color:#000000;">
            Cibs Royal adalah toko kue modern berbasis kafe yang menyajikan aneka roti, kue, dan minuman dengan rasa istimewa.
Selain menikmati sajian lezat, pengunjung juga dapat bersantai dan berkumpul dalam suasana kafe yang nyaman dan estetik.
Dengan konsep “Bakery & Café in One Place”, kami menghadirkan pengalaman terbaik di setiap rasa dan momen bersama.
          </p>
        </div>

        <!-- Kolom Kanan -->
        <div class="col-lg-6 text-center">
          <img src="assets/img/logo.png" alt="Logo" class="hero-right-img">
        </div>
      </div>
    </section>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
