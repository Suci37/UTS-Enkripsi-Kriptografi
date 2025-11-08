<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Review</title>

    <!-- Bootstrap (disamakan dengan kritik_admin.php) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

    <style>
      /* === GLOBAL (match kritik_admin.php) === */
      html, body {
        height: 100%;
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #ecdacb 0%, #ffffff 50%, #ecdacb 100%);
        background-attachment: fixed;
      }

      /* === NAVBAR BLUR TRANSPARAN (match kritik_admin.php) === */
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

      /* === TOMBOL LOGOUT (match kritik_admin.php) === */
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

      /* Spasi konten agar tidak tertutup navbar */
      .page-spacer { padding-top: 100px; }

      /* === FREEZE HEADER TABEL (sticky) === */
      .table-container {
        max-height: 65vh;
        overflow-y: auto;
      }
      .table-sticky thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #ffffff;
        box-shadow: inset 0 -1px 0 #dee2e6;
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

    <!-- NAVBAR (disamakan dengan kritik_admin.php) -->
    <nav class="navbar-1-1 navbar navbar-expand-lg navbar-light">
      <div class="container">
        <div class="me-3">
          Halo <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarReviewAdmin" aria-controls="navbarReviewAdmin"
                aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarReviewAdmin">
          <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link px-md-4" href="homepage_admin.php">Daftar Akun</a>
            </li>
            <li class="nav-item">
              <a class="nav-link px-md-4" href="kritik_admin.php">Kritik dan Saran</a>
            </li>
            <li class="nav-item">
              <a class="nav-link px-md-4 active" aria-current="page" href="review_admin.php">Review</a>
            </li>
          </ul>
          <div class="d-flex">
            <a class="btn btn-get-started btn-get-started-blue" href="logout.php">Logout</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- KONTEN -->
    <section class="h-100 w-100 bg-transparent page-spacer" style="box-sizing: border-box">
      <div align="center">
        <h1>Review Konsumen</h1>
      </div>
      <div class="container" align="center">
        <center>
          <div class="table-container">
            <table class="table table-light table-striped table-sticky">
              <thead>
                <tr>
                  <th scope="col">No.</th>
                  <th scope="col">Review (Input dari User)</th>
                  <th scope="col">Review (Hasil Enkripsi)</th>
                  <th scope="col">Gambar</th>
                  <th scope="col">Encode Gambar</th>
                </tr>
              </thead>
              <tbody>
                <?php
                function rot13_simetri($s){
                    for($i=0; $i < strlen($s); $i++){
                        $c = ord($s[$i]);
                        if ( ($c >= ord('n') && $c <= ord('z')) || ($c >= ord('N') && $c <= ord('Z')) ) {
                            $c -= 13;
                        } elseif ( ($c >= ord('a') && $c <= ord('m')) || ($c >= ord('A') && $c <= ord('M')) ) {
                            $c += 13;
                        }
                        $s[$i] = chr($c);
                    }
                    return $s;
                }

                include 'config.php';
                $query = mysqli_query ($connection, "SELECT * from review");
                $s=1;
                while ($data=mysqli_fetch_array($query)) { 
                    $stored = $data['review']; // persis yang dikirim user

                    // Parameter AES konsisten
                    $cipher = "AES-256-CBC";
                    $secret = "12345678901234567890123456789012";
                    $option = 0;
                    $iv = str_repeat("0", openssl_cipher_iv_length($cipher));

                    // Deteksi apakah $stored adalah ciphertext (base64) yang valid untuk didekripsi
                    $looks_base64 = (bool) preg_match('/^[A-Za-z0-9+\/=]+$/', $stored) && (strlen($stored) % 4 === 0);
                    $tryDecrypt = $looks_base64 ? openssl_decrypt($stored, $cipher, $secret, $option, $iv) : false;

                    if ($tryDecrypt !== false) {
                        // CASE: user kirim CIPHERTEXT
                        $left_col  = $stored;                     // tampilkan ciphertext apa adanya
                        $right_col = rot13_simetri($tryDecrypt);  // tampilkan plaintext (AES dec -> ROT13 balik)
                    } else {
                        // CASE: user kirim PLAINTEXT
                        $left_col  = $stored; // tampilkan plaintext apa adanya
                        // tampilkan ciphertext hasil enkripsi (ROT13 -> AES)
                        $right_col = openssl_encrypt(rot13_simetri($stored), $cipher, $secret, $option, $iv);
                    }
                ?>
                  <tr>
                    <td><?php echo $s++?></td>

                    <!-- Review (persis yang tersimpan dari user) -->
                    <td style="word-break: break-all; white-space: pre-wrap;">
                      <?php echo htmlspecialchars($left_col); ?>
                    </td>

                    <!-- Review (Ciphertext/Plaintext hasil transformasi kebalikan) -->
                    <td style="word-break: break-all; white-space: pre-wrap; font-family: monospace;">
                      <?php echo htmlspecialchars($right_col); ?>
                    </td>

                    <!-- Gambar -->
                    <td>
                      <?php
                        $base64 = $data['image'];
                        if (!empty($base64)) {
                          echo '<img src="data:image/gif;base64,'.$base64.'" width="200" height="200" />';
                        } else {
                          echo '-';
                        }
                      ?>
                    </td>

                    <!-- Encode Gambar (base64 mentah) -->
                    <td style="word-break: break-all; white-space: pre-wrap; font-family: monospace;">
                      <?php echo htmlspecialchars($data['image']); ?>
                    </td>
                  </tr>
                <?php } ?> 
              </tbody>
            </table>
          </div>
        </center>
      </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
  </body>
</html>
