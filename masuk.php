<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Product In</title>
    <!-- Simple Datatables CSS -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <!-- Bootstrap 5 Dark CSS (gunakan versi resmi bootstrap) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
        }
        .sb-topnav, .sb-sidenav {
            background-color: #1f1f1f !important;
        }
        .sb-sidenav .nav-link {
            color: #e0e0e0 !important;
        }
        .card {
            background-color: #1f1f1f;
            color: #e0e0e0;
        }
        table.table-dark {
            background-color: #1f1f1f;
            color: #e0e0e0;
        }
        table.table-dark thead {
            background-color: #333333;
        }
        table.table-dark tbody tr {
            background-color: #1f1f1f;
        }
        .modal-content {
            background-color: #1f1f1f;
            color: #e0e0e0;
        }

        /* Hide pagination and entries selector */
        .dataTable-pagination, .dataTable-selector {
            display: none !important;
        }
    </style>
</head>
<body class="sb-nav-fixed bg-dark text-light">
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="index.php">SmartMart</a>
</nav>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <a class="nav-link text-light" href="index.php"><i class="fas fa-box"></i> Stock Product</a>
                    <a class="nav-link text-light" href="dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
                    <a class="nav-link text-light" href="masuk.php"><i class="fas fa-arrow-down"></i> Product In</a>
                    <a class="nav-link text-light" href="keluar.php"><i class="fas fa-arrow-up"></i> Product Out</a>
                    <a class="nav-link text-light" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">
            <h1 class="mt-4">Product In</h1>
            <div class="card mb-4 bg-secondary text-light">
                <div class="card-header">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">Add Product</button>
                </div>
                <div class="card-body bg-dark">
                    <table id="datatablesSimple" class="table table-dark table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID Product</th>
                                <th>Product Name</th>
                                <th>Supplier</th>
                                <th>Supplier Price / Qty</th>
                                <th>Quantity</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($conn, "
                                SELECT comein.*, stock.productname, stock.idproduct 
                                FROM comein 
                                JOIN stock ON comein.idproduct = stock.idproduct 
                                ORDER BY comein.idin DESC
                            ");
                            while ($row = mysqli_fetch_array($query)) {
                                $idin = $row['idin'];
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['idproduct']); ?></td>
                                <td><?= htmlspecialchars($row['productname']); ?></td>
                                <td><?= htmlspecialchars($row['information']); ?></td>
                                <td>Rp<?= number_format($row['supplierprice'], 0, ',', '.'); ?></td>
                                <td><?= $row['qty']; ?></td>
                                <td><?= $row['date']; ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $idin; ?>">Edit</button>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $idin; ?>">
                                        <button class="btn btn-danger btn-sm" name="hapusproductin" onclick="return confirm('Delete this entry?')">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="edit<?= $idin; ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark text-light">
                                        <form method="post">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Product In</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $idin; ?>">
                                                <label>Quantity</label>
                                                <input type="number" name="qty" class="form-control bg-secondary text-light border-0" value="<?= $row['qty']; ?>" required />
                                                <br />
                                                <label>Supplier Price</label>
                                                <input type="number" name="supplierprice" class="form-control bg-secondary text-light border-0" value="<?= $row['supplierprice']; ?>" required />
                                                <br />
                                                <label>Supplier</label>
                                                <input type="text" name="recipient" class="form-control bg-secondary text-light border-0" value="<?= htmlspecialchars($row['information']); ?>" required />
                                                <br />
                                                <button type="submit" name="editproductin" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer class="py-4 bg-dark text-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">&copy; SmartMart 2025</div>
                    <div>
                        <a href="#" class="text-light">Privacy</a> &middot; <a href="#" class="text-light">Terms</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Modal Tambah Product In -->
<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header">
                <h4 class="modal-title">Add Product In</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <label>Product</label>
                    <select name="product" class="form-control bg-secondary text-light border-0" required>
                        <?php
                        $getalldata = mysqli_query($conn, "SELECT * FROM stock");
                        while ($fetcharray = mysqli_fetch_array($getalldata)) {
                            $namabarangnya = $fetcharray['productname'];
                            $idbarangnya = $fetcharray['idproduct'];
                        ?>
                        <option value="<?= $idbarangnya; ?>"><?= htmlspecialchars($namabarangnya); ?></option>
                        <?php } ?>
                    </select>
                    <br />
                    <label>Quantity</label>
                    <input type="number" name="qty" class="form-control bg-secondary text-light border-0" placeholder="Quantity" min="1" required />
                    <br />
                    <label>Supplier Price</label>
                    <input type="number" name="supplierprice" class="form-control bg-secondary text-light border-0" placeholder="Supplier Price" min="0" required />
                    <br />
                    <label>Supplier</label>
                    <input type="text" name="recipient" class="form-control bg-secondary text-light border-0" placeholder="Supplier" required />
                    <br />
                    <button type="submit" class="btn btn-primary" name="productin">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
// Inisialisasi datatable tanpa pagination (tampilkan semua data)
const dataTable = new simpleDatatables.DataTable("#datatablesSimple", {
    perPage: 10000, // anggap ini "tanpa pagination" karena defaultnya 10
    searchable: true,
    fixedHeight: false,
    perPageSelect: false // hilangkan dropdown jumlah data per halaman
});
</script>
</body>
</html>
