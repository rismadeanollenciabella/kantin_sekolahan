<?php
include "koneksi.php";

if(isset($_POST['beli'])){

    $menu_id = $_POST['menu_id'];
    $jumlah = $_POST['jumlah'];

    $menu = mysqli_fetch_assoc(
        mysqli_query($conn,
        "SELECT * FROM menu WHERE id='$menu_id'")
    );

    $subtotal = $menu['harga'] * $jumlah;

    mysqli_query($conn,
        "INSERT INTO transaksi(total_harga)
         VALUES('$subtotal')");

    $transaksi_id = mysqli_insert_id($conn);

    mysqli_query($conn,
        "INSERT INTO detail_transaksi(
            transaksi_id,
            menu_id,
            jumlah,
            subtotal
        )
        VALUES(
            '$transaksi_id',
            '$menu_id',
            '$jumlah',
            '$subtotal'
        )");

    mysqli_query($conn,
        "UPDATE menu
         SET stok = stok - $jumlah
         WHERE id='$menu_id'");

    echo "Transaksi berhasil";
}
?>

<h2>Transaksi Pembelian</h2>

<form method="POST">

    Menu:
    <select name="menu_id">
        <?php
        $menu = mysqli_query($conn,"SELECT * FROM menu");

        while($m = mysqli_fetch_assoc($menu)){
            echo "<option value='$m[id]'>
                $m[nama_menu] - Rp$m[harga]
            </option>";
        }
        ?>
    </select>

    <br><br>

    Jumlah:
    <input type="number" name="jumlah">

    <br><br>

    <button name="beli">Beli</button>

</form>