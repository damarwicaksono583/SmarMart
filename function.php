<?php
session_start();

// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "smartmart");

/* ---------------------------
   Tambah Produk ke Stock
----------------------------*/
if (isset($_POST['addnewproduct'])) {
    $productname = $_POST['productname'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $harga_jual = $_POST['harga_jual'];

    $addtotable = mysqli_query($conn, "INSERT INTO stock (productname, description, stock, harga_jual) 
        VALUES('$productname','$description','$stock','$harga_jual')");
    header('location:index.php');
}

/* ---------------------------
   Barang Masuk
----------------------------*/
if (isset($_POST['productin'])) {
    $product = $_POST['product'];
    $recipient = $_POST['recipient'];
    $qty = $_POST['qty'];
    $supplierprice = $_POST['supplierprice'];

    mysqli_query($conn, "INSERT INTO comein (idproduct, information, qty, supplierprice) 
        VALUES('$product','$recipient','$qty','$supplierprice')");
    mysqli_query($conn, "UPDATE stock SET stock = stock + $qty WHERE idproduct='$product'");

    header('location:masuk.php');
}

/* ---------------------------
   Edit Barang Masuk
----------------------------*/
if (isset($_POST['editproductin'])) {
    $id = $_POST['id'];
    $qtybaru = $_POST['qty'];
    $recipient = $_POST['recipient'];
    $supplierprice = $_POST['supplierprice'];

    $cek = mysqli_query($conn, "SELECT * FROM comein WHERE idin='$id'");
    $data = mysqli_fetch_assoc($cek);
    $idproduct = $data['idproduct'];
    $qtylama = $data['qty'];

    $selisih = $qtybaru - $qtylama;
    mysqli_query($conn, "UPDATE stock SET stock = stock + $selisih WHERE idproduct='$idproduct'");
    mysqli_query($conn, "UPDATE comein 
        SET qty='$qtybaru', information='$recipient', supplierprice='$supplierprice' 
        WHERE idin='$id'");

    header('location:masuk.php');
}

/* ---------------------------
   Hapus Barang Masuk
----------------------------*/
if (isset($_POST['hapusproductin'])) {
    $id = $_POST['id'];
    $cek = mysqli_query($conn, "SELECT * FROM comein WHERE idin='$id'");
    $data = mysqli_fetch_assoc($cek);
    $idproduct = $data['idproduct'];
    $qty = $data['qty'];

    mysqli_query($conn, "UPDATE stock SET stock = stock - $qty WHERE idproduct='$idproduct'");
    mysqli_query($conn, "DELETE FROM comein WHERE idin='$id'");

    header('location:masuk.php');
}

/* ---------------------------
   Barang Keluar Manual
----------------------------*/
if (isset($_POST['productout'])) {
    $product = $_POST['product'];
    $recipient = $_POST['recipient'];
    $qty = $_POST['qty'];

    mysqli_query($conn, "INSERT INTO comeout (idproduct, recipient, qty) 
        VALUES('$product','$recipient','$qty')");
    mysqli_query($conn, "UPDATE stock SET stock = stock - $qty WHERE idproduct='$product'");

    header('location:keluar.php');
}

/* ---------------------------
   Edit Produk di Stock
----------------------------*/
if (isset($_POST['updateproduct'])) {
    $idproduct = $_POST['idproduct'];
    $productname = $_POST['productname'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $harga_jual = $_POST['harga_jual'];

    mysqli_query($conn, "UPDATE stock 
        SET productname='$productname', description='$description', stock='$stock', harga_jual='$harga_jual' 
        WHERE idproduct='$idproduct'");

    header('location:index.php');
}

/* ---------------------------
   Hapus Produk di Stock
----------------------------*/
if (isset($_POST['deleteproduct'])) {
    $idproduct = $_POST['idproduct'];
    mysqli_query($conn, "DELETE FROM stock WHERE idproduct='$idproduct'");
    header('location:index.php');
}

/* ---------------------------
   Transaksi Multi-Produk (Kasir)
----------------------------*/
if (isset($_POST['submit_transaction'])) {
    $recipient = htmlspecialchars($_POST['recipient']);
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];

    $tanggal = date("Y-m-d H:i:s");
    $total = 0;

    // Hitung total harga
    for ($i = 0; $i < count($produk); $i++) {
        $idproduk = $produk[$i];
        $qty = (int)$jumlah[$i];
        $cekHarga = mysqli_query($conn, "SELECT harga_jual FROM stock WHERE idproduct='$idproduk'");
        $hargaData = mysqli_fetch_assoc($cekHarga);
        $harga = (int)$hargaData['harga_jual'];
        $total += $harga * $qty;
    }

    // Simpan transaksi utama
    mysqli_query($conn, "INSERT INTO transaksi (tanggal, namapembeli, total) VALUES ('$tanggal', '$recipient', $total)");
    $idtransaksi = mysqli_insert_id($conn);

    // Simpan detail transaksi & kurangi stok
    for ($i = 0; $i < count($produk); $i++) {
        $idproduk = $produk[$i];
        $qty = (int)$jumlah[$i];

        // Harga satuan
        $cekHarga = mysqli_query($conn, "SELECT harga_jual, stock FROM stock WHERE idproduct='$idproduk'");
        $data = mysqli_fetch_assoc($cekHarga);
        $harga = (int)$data['harga_jual'];
        $stoksekarang = (int)$data['stock'];

        // Insert ke detail_transaksi
        mysqli_query($conn, "INSERT INTO detail_transaksi (idtransaksi, idproduct, qty, harga_satuan) 
            VALUES ($idtransaksi, '$idproduk', $qty, $harga)");

        // Update stok
        $newstok = $stoksekarang - $qty;
        mysqli_query($conn, "UPDATE stock SET stock=$newstok WHERE idproduct='$idproduk'");
    }

    // Simpan ID transaksi untuk struk
    $_SESSION['last_transaction_id'] = $idtransaksi;

    // Redirect ke struk
    header("Location: struk.php?id=$idtransaksi");
    exit;
}
?>
