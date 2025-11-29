<?php
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "simbs");

// cek koneksi udah terhubung database belum
if (!$conn) {
    die("koneksi database gagal:" . mysqli_connect_error());
}

// fungsi untuk select menggunakan query
function query($query) {
    global $conn;
    
    $result = mysqli_query($conn, $query);
    $rows = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row; 
    }
    
    return $rows;
}

// ==========================================
// FUNGSI USER (REGISTER & LOGIN)
// ==========================================

// fungsi untuk register
function register($data){
    global $conn;

    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);

    // memvalidasi apakah username/email sudah terdaftar
    $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username' OR email = '$email'");
    if(mysqli_fetch_assoc($query) != NULL){
        return "username atau email sudah terdaftar, gunakan yang lain!";
    }

    // validasi cek panjang password (minimal 8 karakter)
    if(strlen($password) < 8){
        return "password harus mengandung minimal 8 karakter!";
    }    

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // menambahkan user yang sudah regis
    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");

    return true;
}

// fungsi untuk login
function login($data){
    global $conn;

    $username = $data['username'];
    $password = $data['password'];

    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        } else {
            return "Password salah!";
        }
    } else {
        return "Username tidak terdaftar!";
    }
}

// ==========================================
// FUNGSI KATEGORI (CRUD)
// ==========================================

// fungsi upload gambar kategori
function upload_gambar_kategori($id_kategori, $nama_kategori)
{
    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        echo "<script>
                alert('Pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar (maks 5MB)
    if ($ukuranFile > 5000000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // generate nama gambar baru
    $namaFileBaru = "kategori_" . $id_kategori . "_" . str_replace(' ', '_', $nama_kategori);
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// fungsi menambah kategori
function tambah_kategori($data)
{
    global $conn;

    $nama_kategori = htmlspecialchars($data['nama_kategori']);
    
    // Dapatkan id kategori yang akan dibuat (MAX ID + 1)
    $result = mysqli_query($conn, "SELECT MAX(id_kategori) as max_id FROM kategori");
    $row = mysqli_fetch_assoc($result);
    $id_kategori_baru = $row['max_id'] + 1;
    
    // Upload gambar
    $gambar = upload_gambar_kategori($id_kategori_baru, $nama_kategori);
    if (!$gambar) {
        return false;
    }
    
    $query = "INSERT INTO kategori (nama_kategori, gambar) VALUES ('$nama_kategori', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi menghapus kategori
function hapus_kategori($id)
{
    global $conn;

    $query = "DELETE FROM kategori WHERE id_kategori = $id";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi mengubah kategori
function ubah_kategori($data)
{
    global $conn;

    $id = $data['id_kategori'];
    $nama_kategori = htmlspecialchars($data['nama_kategori']);
    $gambar_lama = htmlspecialchars($data['gambar_lama']);
    
    // Cek apakah user upload gambar baru
    if($_FILES['gambar']['error'] === 4){
        // Jika tidak upload gambar baru, pakai gambar lama
        $gambar = $gambar_lama;
    } else {
        // Upload gambar baru
        $gambar = upload_gambar_kategori($id, $nama_kategori);
        if(!$gambar){
            return false;
        }
    }
    
    $query = "UPDATE kategori SET nama_kategori = '$nama_kategori', gambar = '$gambar' WHERE id_kategori = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi mencari kategori
function search_kategori($keyword)
{
    global $conn;

    $query = "SELECT * FROM kategori WHERE nama_kategori LIKE '%$keyword%' ORDER BY tanggal_input DESC";

    return query($query);
}

// ==========================================
// FUNGSI BUKU (CRUD)
// ==========================================

// fungsi upload gambar buku
function upload_gambar_buku($id_buku, $judul)
{
    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        echo "<script>
                alert('Pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar (maks 5MB)
    if ($ukuranFile > 5000000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // generate nama gambar baru
    // Perbaikan: $judul_buku -> $judul (sesuai parameter function)
    $namaFileBaru = $id_buku . "_" . $judul;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// fungsi tambah buku
function tambah_buku($data)
{
    global $conn;

    // Ambil data dari form - nama input di form adalah 'penulis'
    $judul = htmlspecialchars($data['judul']);
    $penulis = htmlspecialchars($data['penulis']); // SESUAIKAN: penulis bukan pengarang
    $penerbit = htmlspecialchars($data['penerbit']);
    $tahun_terbit = htmlspecialchars($data['tahun_terbit']);
    $id_kategori = htmlspecialchars($data['id_kategori']);
    $stok = htmlspecialchars($data['stok']);

    // mendapat id buku yang terbaru
    $result = mysqli_query($conn, "SELECT MAX(id_buku) as max_id FROM buku");
    $row = mysqli_fetch_assoc($result);
    $id_buku_baru = $row['max_id'] + 1;

    // upload gambar
    $gambar = upload_gambar_buku($id_buku_baru, $judul);
    if (!$gambar) {
        return false;
    }

    // Query sesuai dengan kolom database (penulis)
    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, id_kategori, stok, gambar)
              VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$id_kategori', '$stok', '$gambar')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi menghapus buku
function hapus_buku($id)
{
    global $conn;

    $query = "DELETE FROM buku WHERE id_buku = $id";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi mengubah buku
function ubah_buku($data)
{
    global $conn;

    $id = $data['id_buku'];
    $judul = htmlspecialchars($data['judul']);
    $penulis = htmlspecialchars($data['penulis']); // SESUAIKAN: penulis bukan pengarang
    $penerbit = htmlspecialchars($data['penerbit']);
    $tahun_terbit = htmlspecialchars($data['tahun_terbit']);
    $id_kategori = htmlspecialchars($data['id_kategori']);
    $stok = htmlspecialchars($data['stok']);
    $gambar_lama = htmlspecialchars($data['gambar_lama']);

    // cek apakah user upload gambar yang baru
    if($_FILES['gambar']['error'] === 4){
        // jika tidak upload gambar baru, pakai gambar lama
        $gambar = $gambar_lama;
    } else {
        $gambar = upload_gambar_buku($id, $judul);
        if(!$gambar){
            return false;
        }
    }

    // Query UPDATE sesuai dengan kolom database (penulis)
    $query = "UPDATE buku SET 
              judul = '$judul', 
              penulis = '$penulis', 
              penerbit = '$penerbit', 
              tahun_terbit = '$tahun_terbit',
              id_kategori = '$id_kategori', 
              stok = '$stok', 
              gambar = '$gambar'
              WHERE id_buku = $id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi search buku
function search_buku($keyword)
{
    global $conn;

    // Perbaikan query SQL yang berantakan
    $query = "SELECT buku.*, kategori.nama_kategori
              FROM buku 
              JOIN kategori ON buku.id_kategori = kategori.id_kategori
              WHERE judul LIKE '%$keyword%' 
              OR penulis LIKE '%$keyword%' 
              OR penerbit LIKE '%$keyword%'
              ORDER BY tanggal_input DESC";

    return query($query);
}
?>