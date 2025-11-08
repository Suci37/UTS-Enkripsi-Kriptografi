<?php 
    include "config.php";

    // Ambil input
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

    // Proses gambar (opsional)
    $base64 = '';
    if (isset($_FILES['file']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
        $filecontent = file_get_contents($_FILES['file']['tmp_name']);
        $base64 = rtrim(base64_encode($filecontent));
    }

    // Simpan ke database APA ADANYA:
    // Asumsi tabel: review(id AUTO_INCREMENT, review TEXT, image LONGTEXT/TEXT)
    $comment_esc = mysqli_real_escape_string($connection, $comment);
    $base64_esc  = mysqli_real_escape_string($connection, $base64);

    $query = mysqli_query($connection, "INSERT INTO review VALUES ('', '$comment_esc', '$base64_esc')") 
             or die (mysqli_error($connection));

    if($query){
        echo "
            <script>
                alert('Review telah terkirim. Terima kasih atas kepedulian Anda.');
                document.location.href = 'homepage.php';
            </script>
        ";
    } else {
        echo 'proses gagal';
    }
?>
