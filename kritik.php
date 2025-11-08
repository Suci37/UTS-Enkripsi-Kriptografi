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
  <title>Kritik dan Saran</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom, #ecdacb 0%, #ffffff 50%, #ecdacb 100%);
      background-attachment: fixed;
    }
    .navbar-1-1.navbar-light {
      background: rgba(255, 255, 255, 0.18) !important;
      backdrop-filter: blur(14px) saturate(120%);
      -webkit-backdrop-filter: blur(14px) saturate(120%);
      border: 1px solid rgba(255, 255, 255, 0.25);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      z-index: 1000;
      padding: 1rem 2rem;
      transition: all 0.3s ease-in-out;
    }
    .navbar-1-1 .navbar-nav { gap: 2.5rem; }
    .navbar-1-1 .navbar-nav .nav-link {
      color: #0b2530 !important;
      font-weight: 600;
      letter-spacing: 0.3px;
      position: relative;
      transition: color 0.25s ease;
    }
    .navbar-1-1 .navbar-nav .nav-link:hover { color: #b26a00 !important; }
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
    .btn-get-started {
      border-radius: 20px;
      padding: 10px 26px;
      font-weight: 500;
    }
    .btn-get-started-blue {
      background-color: #784105ff;
      color: #fff;
      border: none;
      transition: 0.3s;
    }
    .btn-get-started-blue:hover { background-color: #7d4500ff; }
    main { padding-top: 100px; }
    .kritik-section {
      text-align: center;
      color: #243142;
      padding: 2.5rem 1rem 3rem;
    }
    .kritik-section h1 {
      font-weight: 700;
      margin-bottom: 1rem;
      color: #243142;
    }
    .kritik-section p {
      font-weight: 300;
      color: #000000;
      margin-bottom: 2rem;
    }
    textarea {
      width: 90%;
      max-width: 600px;
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px;
      font-size: 1rem;
      font-family: 'Poppins', sans-serif;
      resize: none;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    button.btn-primary {
      margin-top: 1rem;
      background-color: #784105ff;
      border: none;
      padding: 10px 30px;
      font-weight: 600;
      border-radius: 8px;
      transition: 0.3s;
    }
    button.btn-primary:hover { background-color: #7d4500ff; }
  </style>
</head>
<body>

  <nav class="navbar-1-1 navbar navbar-expand-lg navbar-light">
    <div class="container">
      <div class="me-3">
        Halo <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
      </div>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarKritik" aria-controls="navbarKritik"
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarKritik">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="kritik.php">Kritik dan Saran</a></li>
          <li class="nav-item"><a class="nav-link" href="review.php">Review</a></li>
        </ul>
        <div class="d-flex">
          <a class="btn btn-get-started btn-get-started-blue" href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <main>
    <section class="kritik-section">
      <h1>Kritik dan Saran</h1>
      <p>Tak ada gading yang tak retak. Silakan tuliskan kritik dan saran Anda agar kami dapat berbenah.</p>

      <form action="enkripsi_kritik.php" method="POST">
        <textarea name="comment" id="Textarea1" rows="8" placeholder="Tulis kritik dan saran Anda di sini..."></textarea>
        <br>
        <button type="submit" class="btn btn-primary">Kirim</button>
      </form>
    </section>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
