<?php
    session_start();
    // PERBAIKAN: session check yang benar
    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    // Ambil id dari URL
    $id = $_GET['id'];

    // PERBAIKAN: panggil function hapus_kategori (bukan hapus_data)
    if(hapus_kategori($id) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus dari database!');
                document.location.href = 'kategori.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data gagal dihapus dari database!');
                document.location.href = 'kategori.php';
            </script>
        ";
    }
?>