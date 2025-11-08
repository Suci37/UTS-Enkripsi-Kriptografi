<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Review</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

    <style>
      /* === GLOBAL === */
      html, body {
        height: 100%;
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #ecdacb 0%, #ffffff 50%, #ecdacb 100%);
        background-attachment: fixed;
      }

      /* === NAVBAR BLUR TRANSPARAN === */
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

      .navbar-1-1 .navbar-nav .nav-link:hover {
        color: #b26a00 !important;
      }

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

      /* Tombol logout */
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

      .btn-get-started-blue:hover {
        background-color: #7d4500ff;
      }

      /* === BUTTON KIRIM === */
      button.btn-primary {
        margin-top: 1rem;
        background-color: #784105ff;
        border: none;
        padding: 10px 30px;
        font-weight: 600;
        border-radius: 8px;
        transition: 0.3s;
      }

      button.btn-primary:hover {
        background-color: #7d4500ff;
      }

      /* === TEXTAREA === */
      textarea {
        width: 90%;
        max-width: 600px;
        height: 180px;
        border-radius: 10px;
        border: 1px solid #ccc;
        padding: 10px;
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
        resize: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      }

      /* === FILE INPUT === */
      .file-container {
        width: 90%;
        max-width: 600px;
        margin: 0 auto;
      }

      .form-control[type="file"] {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      }

    </style>
  </head>
  <body>
      <?php
          session_start(); 
          if(empty($_SESSION['username'])) {
              echo "
                  <script>
                      alert('Anda belum login. Silakan login terlebih dahulu.');
                      document.location.href = 'login.php';
                  </script>
              ";
          }
      ?>

      <!-- === NAVBAR === -->
      <nav class="navbar-1-1 navbar navbar-expand-lg navbar-light">
        <div class="container">
          <div class="me-3">
            Halo <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
          </div>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                  data-bs-target="#navbarReview" aria-controls="navbarReview"
                  aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarReview">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
              <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
              <li class="nav-item"><a class="nav-link" href="kritik.php">Kritik dan Saran</a></li>
              <li class="nav-item"><a class="nav-link active" aria-current="page" href="review.php">Review</a></li>
            </ul>
            <div class="d-flex">
              <a class="btn btn-get-started btn-get-started-blue" href="logout.php">Logout</a>
            </div>
          </div>
        </div>
      </nav>

      <br><br><br><br>

      <center>
          <h1>Review</h1>
          <p>Silahkan tulis testimoni dan review Anda terhadap produk dan pelayanan kami.</p>
      </center>

      <div align="center">
          <!-- PENTING: enctype untuk upload file -->
          <form action="enkripsi_review.php" method="POST" enctype="multipart/form-data">
              <textarea name="comment" id="Textarea1" placeholder="Tulis review Anda di sini..."></textarea> <br><br>

              <label for="file">Silakan tambahkan foto (jpg)</label><br>

              <div class="file-container">
                  <input class="form-control" type="file" id="file" name="file"><br>
              </div>

              <button type="submit" class="btn btn-primary">Kirim</button> <br>
          </form>
      </div>

      <!-- Bootstrap JS -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
