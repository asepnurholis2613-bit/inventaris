<?php

include "config/koneksi.php";


// Mengambil data dari form tambah.php

$kode_inventaris = $_POST['kode_inventaris'];

$nama_barang = $_POST['nama_barang'];

$kategori_barang = $_POST['kategori_barang'];

$jumlah_barang = $_POST['jumlah_barang'];

$kondisi_barang = $_POST['kondisi_barang'];

$lokasi_penyimpanan = $_POST['lokasi_penyimpanan'];



// Simpan data ke database

$query = mysqli_query($conn, 

"INSERT INTO inventaris 
(
kode_inventaris,
nama_barang,
kategori_barang,
jumlah_barang,
kondisi_barang,
lokasi_penyimpanan
)

VALUES

(
'$kode_inventaris',
'$nama_barang',
'$kategori_barang',
'$jumlah_barang',
'$kondisi_barang',
'$lokasi_penyimpanan'
)

");



// Cek berhasil atau gagal

if($query){

    echo "
    <script>
    alert('Data inventaris berhasil ditambahkan');
    window.location='index.php';
    </script>
    ";

}
else{

    echo "
    <script>
    alert('Data gagal disimpan');
    window.history.back();
    </script>
    ";

}


?>