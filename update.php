<?php

include "config/koneksi.php";


// Mengambil data dari form edit

$id = $_POST['id'];

$kode_inventaris = $_POST['kode_inventaris'];

$nama_barang = $_POST['nama_barang'];

$kategori_barang = $_POST['kategori_barang'];

$jumlah_barang = $_POST['jumlah_barang'];

$kondisi_barang = $_POST['kondisi_barang'];

$lokasi_penyimpanan = $_POST['lokasi_penyimpanan'];



// Query update data

$query = mysqli_query($conn,

"UPDATE inventaris SET

kode_inventaris='$kode_inventaris',

nama_barang='$nama_barang',

kategori_barang='$kategori_barang',

jumlah_barang='$jumlah_barang',

kondisi_barang='$kondisi_barang',

lokasi_penyimpanan='$lokasi_penyimpanan'

WHERE id='$id'

");



// Cek proses update

if($query){

    echo "
    <script>
    alert('Data inventaris berhasil diperbarui');
    window.location='index.php';
    </script>
    ";

}
else{

    echo "
    <script>
    alert('Data gagal diperbarui');
    window.history.back();
    </script>
    ";

}


?>