<?php
$conn = mysqli_connect("localhost", "root", "", "smartmart");
$produk = mysqli_query($conn, "SELECT * FROM stock");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Kasir</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-3">
  <div class="container">
    <h4>Transaksi Kasir</h4>
    <form method="POST" action="function.php">
      <div class="form-group">
        <label>Nama Pembeli</label>
        <input type="text" name="namapembeli" class="form-control" required>
      </div>
      <div id="produk-wrapper">
        <div class="produk-row row mb-2">
          <div class="col-md-6">
            <select name="produk[]" class="form-control">
              <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
                <option value="<?= $p['idproduct'] ?>"><?= $p['productname'] ?> - Rp<?= $p['harga_jual'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-md-4">
            <input type="number" name="qty[]" class="form-control" placeholder="Qty" required>
          </div>
          <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-remove">X</button>
          </div>
        </div>
      </div>
      <button type="button" id="addRow" class="btn btn-sm btn-secondary mb-2">+ Produk</button>
      <br>
      <button type="submit" name="checkout" class="btn btn-primary">Checkout</button>
    </form>
  </div>

  <script>
    document.getElementById("addRow").onclick = function () {
      let wrapper = document.getElementById("produk-wrapper");
      let row = wrapper.children[0].cloneNode(true);
      row.querySelector("input").value = "";
      wrapper.appendChild(row);
    };

    document.addEventListener("click", function (e) {
      if (e.target && e.target.classList.contains("btn-remove")) {
        e.target.closest(".produk-row").remove();
      }
    });
  </script>
</body>
</html>
