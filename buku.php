<?php
    session_start();

    // Cek apakah user sudah login
    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    //pagination
    $jumlahDataPerHalaman = 2;
    $jumlahData = count(query("SELECT * FROM buku"));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
    $halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
    $awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;
    
    // join untuk menampilkan nama kategori sesuai id kategorinya
    $buku = query("SELECT buku.*, kategori.nama_kategori 
                   FROM buku 
                   JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                   ORDER BY tanggal_input DESC 
                   LIMIT $awalData, $jumlahDataPerHalaman");

    //mencari data buku
    if(isset($_POST['tombol_search'])){
        $buku = search_buku($_POST['keyword']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

    <!-- NAVBAR SECTION START -->
    <nav class="navbar navbar-expand-lg navbar-light bg-success">
        <div class="container">
            <a class="navbar-brand text-white" href="buku.php">SIMBS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="buku.php">Data Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="kategori.php">Data Kategori</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= $_SESSION['username']?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- NAVBAR SECTION END -->
   
    <!-- CONTENT SECTION START -->
    <section class="p-3">
        <div class="container">

            <h1 class="mb-4">Halaman Data Buku</h1>

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                <!-- tombol tambah buku -->
                <a href="tambah_buku.php" class="mb-2">
                    <button class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Buku
                    </button>
                </a>

                <!-- pagination -->
                <nav aria-label="Page navigation" class="mb-2">
                    <ul class="pagination mb-0">
                        <!-- tombol previous -->
                        <?php if ($halamanAktif > 1) : ?>
                            <li class="page-item">
                                <a class="page-link text-success" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                            </li>
                        <?php endif; ?>

                        <!-- daftar halaman -->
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

                        <!-- tombol next -->
                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item">
                                <a class="page-link text-success" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <!-- form search -->
                <form action="" method="POST" class="d-flex mb-2">
                    <input type="text" class="form-control me-2" name="keyword" placeholder="Cari buku..." autocomplete="off" style="width: 250px">
                    <button class="btn btn-success" type="submit" name="tombol_search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>
            </div>
           
            <!-- table untuk daata buku -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = $awalData + 1; ?>
                        <?php foreach($buku as $data): ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td>
                                <img src="img/<?= $data['gambar'] ?>" height="70" width="70" class="rounded" alt="<?= $data['judul'] ?>">
                            </td>
                            <td><?= $data['judul'] ?></td>
                            <td><?= $data['penulis'] ?></td>
                            <td><?= $data['penerbit'] ?></td>
                            <td><?= $data['tahun_terbit'] ?></td>
                            <td>
                                <span class="badge bg-success"><?= $data['nama_kategori'] ?></span>
                            </td>
                            <td><?= $data['stok'] ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($data['tanggal_input'])) ?></td>
                            <td>
                                <a href="ubah_buku.php?id=<?= $data['id_buku'] ?>">
                                    <button class="btn btn-sm btn-success me-1 mb-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                </a>

                                <a href="hapus_buku.php?id=<?= $data['id_buku'] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">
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