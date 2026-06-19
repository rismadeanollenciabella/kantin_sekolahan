<?php
include "koneksi.php";
?>

<h2>Laporan Penjualan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Tanggal</th>
    <th>Total</th>
</tr>

<?php

$total_semua = 0;

$data = mysqli_query($conn,
    "SELECT * FROM transaksi
     ORDER BY id DESC");

while($d = mysqli_fetch_assoc($data)){
    $total_semua += $d['total_harga'];
?>

<tr>
    <td><?= $d['id'] ?></td>
    <td><?= $d['tanggal'] ?></td>
    <td>Rp <?= number_format($d['total_harga']) ?></td>
</tr>

<?php } ?>

<tr>
    <td colspan="2"><b>Total Pendapatan</b></td>
    <td><b>Rp <?= number_format($total_semua) ?></b></td>
</tr>

</table>