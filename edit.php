<?php

include "config/koneksi.php";


// Mengambil ID dari URL

$id = $_GET['id'];


// Mengambil data berdasarkan ID

$query = mysqli_query($conn,

"SELECT * FROM inventaris WHERE id='$id'"

);


$data = mysqli_fetch_assoc($query);


?>


<?php include "template/header.php"; ?>

<?php include "template/navbar.php"; ?>



<div class="container mt-4">


<h2 class="mb-4">
Edit Data Inventaris
</h2>



<div class="card shadow">


<div class="card-body">


<form action="update.php" method="POST">


<!-- ID tersembunyi -->

<input type="hidden" 
name="id"
value="<?= $data['id']; ?>">





<!-- Kode Inventaris -->

<div class="mb-3">


<label class="form-label">

Kode Inventaris

</label>


<input type="text"
name="kode_inventaris"
class="form-control"
value="<?= $data['kode_inventaris']; ?>"
required>


</div>





<!-- Nama Barang -->

<div class="mb-3">


<label class="form-label">

Nama Barang

</label>


<input type="text"
name="nama_barang"
class="form-control"
value="<?= $data['nama_barang']; ?>"
required>


</div>





<!-- Kategori Barang -->

<div class="mb-3">


<label class="form-label">

Kategori Barang

</label>



<select name="kategori_barang"
class="form-select"
required>


<option value="Komputer"
<?= ($data['kategori_barang']=="Komputer") ? "selected" : ""; ?>>

Komputer

</option>



<option value="Monitor"
<?= ($data['kategori_barang']=="Monitor") ? "selected" : ""; ?>>

Monitor

</option>



<option value="Keyboard"
<?= ($data['kategori_barang']=="Keyboard") ? "selected" : ""; ?>>

Keyboard

</option>



<option value="Mouse"
<?= ($data['kategori_barang']=="Mouse") ? "selected" : ""; ?>>

Mouse

</option>



<option value="Printer"
<?= ($data['kategori_barang']=="Printer") ? "selected" : ""; ?>>

Printer

</option>



<option value="Proyektor"
<?= ($data['kategori_barang']=="Proyektor") ? "selected" : ""; ?>>

Proyektor

</option>



<option value="Lainnya"
<?= ($data['kategori_barang']=="Lainnya") ? "selected" : ""; ?>>

Lainnya

</option>


</select>


</div>






<!-- Jumlah Barang -->


<div class="mb-3">


<label class="form-label">

Jumlah Barang

</label>


<input type="number"
name="jumlah_barang"
class="form-control"
value="<?= $data['jumlah_barang']; ?>"
required>


</div>






<!-- Kondisi Barang -->


<div class="mb-3">


<label class="form-label">

Kondisi Barang

</label>


<select name="kondisi_barang"
class="form-select"
required>



<option value="Baik"
<?= ($data['kondisi_barang']=="Baik") ? "selected" : ""; ?>>

Baik

</option>



<option value="Rusak"
<?= ($data['kondisi_barang']=="Rusak") ? "selected" : ""; ?>>

Rusak

</option>



</select>


</div>






<!-- Lokasi Penyimpanan -->


<div class="mb-3">


<label class="form-label">

Lokasi Penyimpanan

</label>


<input type="text"
name="lokasi_penyimpanan"
class="form-control"
value="<?= $data['lokasi_penyimpanan']; ?>"
required>


</div>






<button type="submit"
class="btn btn-primary">

Update Data

</button>


<a href="index.php"
class="btn btn-secondary">

Kembali

</a>




</form>


</div>


</div>


</div>




<?php include "template/footer.php"; ?>