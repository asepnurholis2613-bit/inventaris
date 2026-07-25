<?php

include "template/header.php";

include "template/navbar.php";

?>



<div class="container mt-4">


<h2 class="mb-4">
Tambah Data Inventaris
</h2>



<div class="card shadow">


<div class="card-body">


<form action="simpan.php" method="POST">



<!-- Kode Inventaris -->

<div class="mb-3">

<label class="form-label">
Kode Inventaris
</label>


<input type="text"
name="kode_inventaris"
class="form-control"
placeholder="Contoh : INV001"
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
placeholder="Masukkan nama barang"
required>


</div>





<!-- Kategori -->

<div class="mb-3">

<label class="form-label">
Kategori Barang
</label>


<select name="kategori_barang"
class="form-select"
required>


<option value="">
-- Pilih Kategori --
</option>


<option value="Komputer">
Komputer
</option>


<option value="Monitor">
Monitor
</option>


<option value="Keyboard">
Keyboard
</option>


<option value="Mouse">
Mouse
</option>


<option value="Printer">
Printer
</option>


<option value="Proyektor">
Proyektor
</option>


<option value="Lainnya">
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
min="1"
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


<option value="">
-- Pilih Kondisi --
</option>


<option value="Baik">
Baik
</option>


<option value="Rusak">
Rusak
</option>


</select>


</div>





<!-- Lokasi -->

<div class="mb-3">


<label class="form-label">
Lokasi Penyimpanan
</label>


<input type="text"
name="lokasi_penyimpanan"
class="form-control"
placeholder="Contoh : Lab A"
required>


</div>





<button type="submit"
class="btn btn-primary">

Simpan Data

</button>



<a href="index.php"
class="btn btn-secondary">

Kembali

</a>




</form>


</div>


</div>


</div>




<?php

include "template/footer.php";

?>