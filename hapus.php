<?php

include "config/koneksi.php";


// Mengambil ID dari URL

$id = $_GET['id'];



// Query hapus data

$query = mysqli_query($conn,

"DELETE FROM inventaris WHERE id='$id'"

);



// Cek proses hapus

if($query){

    echo "
    <script>
    alert('Data inventaris berhasil dihapus');
    window.location='index.php';
    </script>
    ";

}
else{

    echo "
    <script>
    alert('Data gagal dihapus');
    window.location='index.php';
    </script>
    ";

}


?>