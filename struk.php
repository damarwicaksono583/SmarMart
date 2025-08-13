<?php
require 'function.php';

if (!isset($_GET['id'])) {
    echo "ID transaksi tidak ditemukan.";
    exit;
}

$idtransaksi = (int)$_GET['id'];

// Ambil data transaksi dari tabel transaksi
$cek_transaksi = mysqli_query($conn, "SELECT * FROM transaksi WHERE idtransaksi = $idtransaksi LIMIT 1");
if (mysqli_num_rows($cek_transaksi) == 0) {
    echo "Data transaksi tidak ditemukan.";
    exit;
}
$data_transaksi = mysqli_fetch_assoc($cek_transaksi);
$recipient = $data_transaksi['namapembeli'];
$tanggal = $data_transaksi['tanggal'];
$total_transaksi = $data_transaksi['total'];

// Ambil detail produk dari detail_transaksi
$query = mysqli_query($conn, "
    SELECT d.qty, d.harga_satuan, s.productname
    FROM detail_transaksi d
    JOIN stock s ON d.idproduct = s.idproduct
    WHERE d.idtransaksi = $idtransaksi
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Belanja</title>
    <style>
        body {
            width: 250px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
        }
        .center {
            text-align: center;
            margin-bottom: 5px;
        }
        hr {
            border: 0;
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        td {
            vertical-align: top;
        }
        .right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        .small {
            font-size: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
        .btn-kembali {
            background: #007bff;
            color: white;
            border: none;
            padding: 6px 12px;
            font-size: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-kembali:hover {
            background: #0056b3;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <a href="keluar.php" class="btn-kembali">← Kembali ke Dashboard</a>
    </div>

    <div class="center">
        <h2>SmartMart</h2>
        <div class="small">
            Jl. Berjaya Bersama No.55<br>
            Telp: 0812-3456-7890
        </div>
        <hr>
        <div><strong>Struk Transaksi</strong></div>
        <div>ID: <?= htmlspecialchars($idtransaksi) ?></div>
        <div>Pembeli: <?= htmlspecialchars($recipient) ?></div>
        <div class="small">Tanggal: <?= date("d-m-Y H:i", strtotime($tanggal)) ?></div>
        <hr>
    </div>

    <table>
        <?php
        while ($d = mysqli_fetch_assoc($query)) {
            $subtotal = $d['qty'] * $d['harga_satuan'];
            echo "<tr><td colspan='2' class='bold'>".htmlspecialchars($d['productname'])."</td></tr>";
            echo "<tr>
                    <td>{$d['qty']} x " . number_format($d['harga_satuan'], 0, ',', '.') . "</td>
                    <td class='right'>" . number_format($subtotal, 0, ',', '.') . "</td>
                  </tr>";
        }
        ?>
        <tr><td colspan="2"><hr></td></tr>
        <tr>
            <td class="bold">Total</td>
            <td class="right bold"><?= number_format($total_transaksi, 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="center small">
        <hr>
        <p>Terima Kasih Telah Belanja!</p>
    </div>

</body>
</html>
