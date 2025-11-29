<?php
    session_start();

    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    // pagination
    $jumlahDataPerHalaman = 2;
    $jumlahData = count(query("SELECT * FROM kategori"));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
    $halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
    $awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;
    
    $kategori = query("SELECT * FROM kategori ORDER BY tanggal_input DESC LIMIT $awalData, $jumlahDataPerHalaman");

    // cari data kategori
    if(isset($_POST['tombol_search'])){
        $kategori = search_kategori($_POST['keyword']);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - SIMBS</title>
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
                <ul class="navbar-nav">
                    <li class="nav-item dropdown"> 
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?= $_SESSION['username']?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- NAVBAR SECTION END  -->
   
    <!-- CONTENT SECTION START -->
    <section class="p-3">
        <div class="container">

            <h1 class="mb-4">Halaman Kategori Buku</h1>

            <!-- TOMBOL, PAGINATION, SEARCH -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <!-- Tombol Tambah -->
                <a href="tambah_kategori.php" class="mb-2">
                    <button class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Kategori
                    </button>
                </a>

                <!-- Pagination -->
                <nav aria-label="Page navigation" class="mb-2">
                    <ul class="pagination mb-0">
                        <!-- Tombol Previous -->
                        <?php if ($halamanAktif > 1) : ?>
                            <li class="page-item">
                                <a class="page-link text-success" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                            </li>
                        <?php endif; ?>

                        <!-- Daftar halaman -->
                        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                            <?php if ($i == $halamanAktif) : ?>
                                <li class="page-item active">
                                    <a class="page-link bg-success border-success" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php else : ?>
                                <li class="page-item">
                                    <a class="page-link text-success" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Tombol Next -->
                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item">
                                <a class="page-link text-success" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <!-- Form Search -->
                <form action="" method="POST" class="d-flex mb-2">
                    <input type="text" class="form-control me-2" name="keyword" placeholder="Cari kategori..." autocomplete="off" style="width: 250px">
                    <button class="btn btn-success" type="submit" name="tombol_search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>
            </div>
           
            <!-- data kategori table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>ID Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Gambar</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = $awalData + 1; ?>
                        <?php foreach($kategori as $data): ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td><?= $data['id_kategori'] ?></td>
                            <td><?= $data['nama_kategori'] ?></td>
                            <td>
                                <?php if(!empty($data['gambar'])): ?>
                                    <img src="img/<?= $data['gambar'] ?>" height="70" width="70" class="rounded" alt="<?= $data['nama_kategori'] ?>">
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak ada gambar</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d-m-Y H:i', strtotime($data['tanggal_input'])) ?></td>
                            <td>
                                <a href="ubah_kategori.php?id=<?= $data['id_kategori'] ?>">
                                    <button class="btn btn-sm btn-success me-1 mb-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                </a>

                                <a href="hapus_kategori.php?id=<?= $data['id_kategori'] ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </a>
                            </td>
                        </tr>
                        <?php $no++; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </section>
    <!-- CONTENT SECTION END -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>