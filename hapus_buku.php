<?php
    session_start();
    
    // Cek apakah user sudah login
    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    // Ambil id dari URL
    $id = $_GET['id'];

    // Panggil function hapus_buku
    if(hapus_buku($id) > 0){
        echo "
            <script>
                alert('Data buku berhasil dihapus!');
                document.location.href = 'buku.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data buku gagal dihapus!');
                document.location.href = 'buku.php';
            </script>
        ";
    }
?>