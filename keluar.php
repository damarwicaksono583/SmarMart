<?php
require 'function.php';

// Fetch product data for dropdown and JS
$produk_result = mysqli_query($conn, "SELECT * FROM stock ORDER BY productname ASC");
$produk_data = [];
while ($row = mysqli_fetch_assoc($produk_result)) {
    $produk_data[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Outgoing Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        const produkData = <?php echo json_encode($produk_data); ?>;

        function updatePriceAndTotal() {
            let total = 0;
            document.querySelectorAll('.product-row').forEach(row => {
                const select = row.querySelector('select[name="produk[]"]');
                const qty = parseInt(row.querySelector('input[name="jumlah[]"]').value) || 0;
                const priceSpan = row.querySelector('.unit-price');
                const selected = produkData.find(p => p.idproduct === select.value);
                if (selected) {
                    const price = parseInt(selected.harga_jual);
                    priceSpan.textContent = 'Rp ' + price.toLocaleString();
                    total += price * qty;
                }
            });
            document.getElementById('total-amount').textContent = 'Rp ' + total.toLocaleString();
        }

        function addProductRow() {
            const container = document.getElementById('product-list');

            const newRow = document.createElement('div');
            newRow.className = 'row g-2 align-items-end mb-2 product-row';

            const options = produkData.map(p =>
                `<option value="${p.idproduct}" data-harga="${p.harga_jual}">${p.productname} (Stock: ${p.stock})</option>`
            ).join('');

            newRow.innerHTML = `
                <div class="col-md-4">
                    <label class="form-label text-light">Product</label>
                    <select name="produk[]" class="form-select" onchange="updatePriceAndTotal()" required>
                        ${options}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-light">Quantity</label>
                    <input type="number" name="jumlah[]" class="form-control" min="1" value="1" oninput="updatePriceAndTotal()" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-light">Unit Price</label>
                    <div class="form-control bg-dark text-white unit-price">Rp 0</div>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="button" class="btn btn-danger mt-4" onclick="this.closest('.row').remove(); updatePriceAndTotal()">Remove</button>
                </div>
            `;
            container.appendChild(newRow);
            updatePriceAndTotal();
        }

        window.addEventListener('DOMContentLoaded', updatePriceAndTotal);
    </script>
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <div class="mb-3">
        <a href="index.php" class="btn btn-outline-light">🔙 Back to Dashboard</a>
    </div>

    <div class="card shadow-sm bg-secondary text-white">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Outgoing Transaction (Sales)</h4>
        </div>
        <div class="card-body">
            <form action="function.php" method="POST" onsubmit="return confirm('Are you sure you want to submit this transaction?')">

                <div class="mb-3">
                    <label for="recipient" class="form-label text-light">Recipient / Customer</label>
                    <input type="text" id="recipient" name="recipient" class="form-control" required placeholder="Customer Name">
                </div>

                <div id="product-list" class="mb-3">
                    <div class="row g-2 align-items-end mb-2 product-row">
                        <div class="col-md-4">
                            <label class="form-label text-light">Product</label>
                            <select name="produk[]" class="form-select" onchange="updatePriceAndTotal()" required>
                                <?php foreach ($produk_data as $p): ?>
                                    <option value="<?= $p['idproduct']; ?>" data-harga="<?= $p['harga_jual']; ?>">
                                        <?= $p['productname']; ?> (Stock: <?= $p['stock']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-light">Quantity</label>
                            <input type="number" name="jumlah[]" class="form-control" min="1" value="1" oninput="updatePriceAndTotal()" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-light">Unit Price</label>
                            <div class="form-control bg-dark text-white unit-price">Rp 0</div>
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="button" class="btn btn-danger mt-4" onclick="this.closest('.row').remove(); updatePriceAndTotal()">Remove</button>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-warning" onclick="addProductRow()">+ Add Product</button>
                </div>

                <div class="mb-3">
                    <h5>Total Amount: <span id="total-amount">Rp 0</span></h5>
                </div>

                <div class="d-grid">
                    <button type="submit" name="submit_transaction" class="btn btn-success">🧾 Submit Transaction</button>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
