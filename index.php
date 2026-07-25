<?php

include "config/koneksi.php";


// TOTAL DATA INVENTARIS

$query_total = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM inventaris");

$data_total = mysqli_fetch_assoc($query_total);

$total = $data_total['total'];




// TOTAL KONDISI BAIK

$query_baik = mysqli_query($conn,
"SELECT COUNT(*) AS baik FROM inventaris 
WHERE kondisi_barang='Baik'");

$data_baik = mysqli_fetch_assoc($query_baik);

$baik = $data_baik['baik'];




// TOTAL KONDISI RUSAK

$query_rusak = mysqli_query($conn,
"SELECT COUNT(*) AS rusak FROM inventaris 
WHERE kondisi_barang='Rusak'");

$data_rusak = mysqli_fetch_assoc($query_rusak);

$rusak = $data_rusak['rusak'];




// AMBIL DATA INVENTARIS

$data = mysqli_query($conn,

"SELECT * FROM inventaris ORDER BY id DESC"

);



?>


<?php include "template/header.php"; ?>


<?php include "template/navbar.php"; ?>



<div class="container mt-4">


<h2>
Dashboard Inventaris Laboratorium
</h2>


<p>
Website Inventaris Laboratorium STTI NIIT digunakan untuk
mengelola data perangkat laboratorium seperti komputer,
monitor, printer, keyboard, mouse, dan perangkat lainnya.
</p>



<!-- CARD STATISTIK -->


<div class="row mt-4">


<div class="col-md-4">


<div class="card bg-primary text-white shadow">


<div class="card-body">


<h5>
Total Inventaris
</h5>


<h1>
<?= $total; ?>
</h1>


</div>

</div>


</div>





<div class="col-md-4">


<div class="card bg-success text-white shadow">


<div class="card-body">


<h5>
Barang Kondisi Baik
</h5>


<h1>
<?= $baik; ?>
</h1>


</div>

</div>


</div>






<div class="col-md-4">


<div class="card bg-danger text-white shadow">


<div class="card-body">


<h5>
Barang Kondisi Rusak
</h5>


<h1>
<?= $rusak; ?>
</h1>


</div>

</div>


</div>



</div>







<!-- DATA TABLE -->


<div class="card mt-5 shadow">


<div class="card-header bg-primary text-white">


Data Inventaris


</div>




<div class="card-body">



<a href="tambah.php" 
class="btn btn-success mb-3">

+ Tambah Inventaris

</a>




<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>No</th>

<th>Kode</th>

<th>Nama Barang</th>

<th>Kategori</th>

<th>Jumlah</th>

<th>Kondisi</th>

<th>Lokasi</th>

<th>Aksi</th>


</tr>


</thead>



<tbody>



<?php


$no=1;


while($row=mysqli_fetch_assoc($data)){


?>


<tr>


<td>

<?= $no++; ?>

</td>



<td>

<?= $row['kode_inventaris']; ?>

</td>




<td>

<?= $row['nama_barang']; ?>

</td>




<td>

<?= $row['kategori_barang']; ?>

</td>




<td>

<?= $row['jumlah_barang']; ?>

</td>





<td>


<?php

if($row['kondisi_barang']=="Baik"){

?>

<span class="badge bg-success">

Baik

</span>


<?php

}else{

?>


<span class="badge bg-danger">

Rusak

</span>


<?php

}

?>


</td>




<td>

<?= $row['lokasi_penyimpanan']; ?>

</td>





<td>



<a href="edit.php?id=<?= $row['id']; ?>" 
class="btn btn-warning btn-sm">

Edit

</a>




<a href="hapus.php?id=<?= $row['id']; ?>" 
onclick="return confirm('Yakin ingin menghapus data?')"
class="btn btn-danger btn-sm">

Hapus

</a>



</td>



</tr>



<?php

}

?>


</tbody>


</table>


</div>


</div>



</div>




<?php include "template/footer.php"; ?>