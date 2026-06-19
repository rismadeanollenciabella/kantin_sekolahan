<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn,
        "INSERT INTO menu(nama_menu,harga,stok)
         VALUES('$nama','$harga','$stok')");
}
?>

<h2>Data Menu Kantin</h2>

<form method="POST">
    Nama Menu:
    <input type="text" name="nama"><br><br>

    Harga:
    <input type="number" name="harga"><br><br>

    Stok:
    <input type="number" name="stok"><br><br>

    <button name="simpan">Simpan</button>
</form>

<hr>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Menu</th>
    <th>Harga</th>
    <th>Stok</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($conn,"SELECT * FROM menu");

while($d = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_menu'] ?></td>
    <td>Rp <?= number_format($d['harga']) ?></td>
    <td><?= $d['stok'] ?></td>
</tr>
<?php } ?>
</table>