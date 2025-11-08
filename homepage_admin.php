<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Homepage Admin</title>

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

    /* === KONTEN === */
    main {
      padding-top: 110px;
    }

    h1 {
      text-align: center;
      color: #243142;
      font-weight: 700;
      margin-bottom: 2rem;
    }

    table {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    th {
      background-color: #784105ff;
      color: #fff;
      text-align: center;
    }

    td {
      text-align: center;
      vertical-align: middle;
    }

    .table-striped tbody tr:nth-of-type(odd) {
      background-color: #f7efe7;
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

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar-1-1 navbar navbar-expand-lg navbar-light">
    <div class="container">
      <div class="me-3">
        Halo <strong><?php echo $_SESSION['username'];?>!</strong>
      </div>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarAdmin" aria-controls="navbarAdmin"
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarAdmin">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="homepage_admin.php">Daftar Akun</a></li>
          <li class="nav-item"><a class="nav-link" href="kritik_admin.php">Kritik dan Saran</a></li>
          <li class="nav-item"><a class="nav-link" href="review_admin.php">Review</a></li>
        </ul>
        <div class="d-flex">
          <a class="btn btn-get-started btn-get-started-blue" href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===== KONTEN ===== -->
  <main>
    <div class="container mt-4">
      <h1>Daftar Akun</h1>

      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th scope="col">No.</th>
            <th scope="col">Username</th>
            <th scope="col">Password</th>
          </tr>
        </thead>
        <tbody>
          <?php
          include 'config.php';
          $query = mysqli_query($connection, "SELECT * FROM account");
          $s = 1;
          while ($data = mysqli_fetch_array($query)) {
            echo "
              <tr>
                <td>{$s}</td>
                <td>{$data['username']}</td>
                <td>{$data['password']}</td>
              </tr>
            ";
            $s++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
