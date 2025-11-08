<?php 
    include "config.php";

    if (!isset($_POST['comment'])) {
        die("Komentar kosong.");
    }

    // Simpan apa adanya (bisa plaintext atau ciphertext)
    $comment = trim($_POST['comment']);
    $comment_esc = mysqli_real_escape_string($connection, $comment);

    // Asumsi struktur tabel: (id AUTO_INCREMENT, kritik TEXT)
    $query = mysqli_query($connection, "INSERT INTO kritik VALUES ('', '$comment_esc')") 
             or die(mysqli_error($connection));

    if ($query){
        echo "
            <script>
                alert('Kritik dan saran telah terkirim. Terima kasih atas kepedulian Anda.');
                document.location.href = 'homepage.php';
            </script>
        ";
    } else {
        echo 'proses gagal';
    }
?>
