<?php
    session_start();
    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    if(isset($_POST['tombol_submit'])){
        if(tambah_kategori($_POST) > 0){
            echo "
                <script>
                    alert('Data kategori berhasil ditambahkan!');
                    document.location.href = 'kategori.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Data kategori gagal ditambahkan!');
                    document.location.href = 'kategori.php';
                </script>
            ";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

    <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light bg-success">
        <div class="container">
            <a class="navbar-brand text-white" href="buku.php">SIMBS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="buku.php">Data Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="kategori.php">Data Kategori</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- NAVBAR SECTION END  -->
   
    <div class="p-4 container">
        <div class="row">
            <h1 class="mb-3">Tambah Data Kategori</h1>
            <a href="kategori.php" class="mb-3 text-success">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Kategori
            </a>
            
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- IMPORTANT: Tambahkan enctype untuk upload file -->
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_kategori" placeholder="Masukkan nama kategori" required autocomplete="off">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar Kategori <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" name="gambar" accept="image/*" required>
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> Format: JPG, JPEG, PNG, Maksimal: 5MB
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <button type="submit" name="tombol_submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Simpan Data
                                </button>
                                <a href="kategori.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>