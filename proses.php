<?php
// koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "oop_form";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Koneksi gagal: ".$conn->connect_error);
}

// Ambil data dari form
$nama       = $_POST['nama'];
$password   = $_POST['password'];
$jenis      = $_POST['jenis'];
$kategori   = $_POST['kategori'];
$deskripsi  = $_POST['deskripsi'];

// Checkbox bisa multiple
$fitur = "";
if(isset($_POST['fitur'])){
    $fitur = implode(", ", $_POST['fitur']); // gabung jadi string
}

// Simpan ke database
$sql = "INSERT INTO produk (nama, password, jenis, fitur, kategori, deskripsi)
        VALUES ('$nama', '$password', '$jenis', '$fitur', '$kategori', '$deskripsi')";

if($conn->query($sql) === TRUE){
    echo "Data berhasil disimpan! <a href='index.php'>Kembali</a>";
} else {
    echo "Error: ".$conn->error;
}

$conn->close();
?>
