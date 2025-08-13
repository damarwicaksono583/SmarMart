<?php
$conn = mysqli_connect("localhost", "root", "", "smartmart");

$tgl1 = $_GET['tgl1'] ?? date('Y-m-01');
$tgl2 = $_GET['tgl2'] ?? date('Y-m-d');
$data = mysqli_query($conn, "SELECT * FROM transaksi WHERE tanggal BETWEEN '$tgl1 00:00:00' AND '$tgl2 23:59:59'");
?>

<form method="GET">
  Dari: <input type="date" name="tgl1" value="<?= $tgl1 ?>">
  Sampai: <input type="date" name="tgl2" value="<?= $tgl2 ?>">
  <button type="submit">Filter</button>
</form>

<table border="1" cellpadding="5">
  <tr><th>ID</th><th>Tanggal</th><th>Pembeli</th><th>Total</th></tr>
  <?php while ($d = mysqli_fetch_assoc($data)) { ?>
    <tr>
      <td><?= $d['idtransaksi'] ?></td>
      <td><?= $d['tanggal'] ?></td>
      <td><?= $d['namapembeli'] ?></td>
      <td>Rp <?= number_format($d['total']) ?></td>
    </tr>
  <?php } ?>
</table>
