<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Stock Product</title>

    <!-- Simple DataTables CSS -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />

    <!-- Bootstrap CSS -->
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
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i
                class="fas fa-bars"></i></button>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            Stock Product
                        </a>
                        <a class="nav-link" href="dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                            Dashboard Stock
                        </a>
                        <a class="nav-link" href="masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-down"></i></div>
                            Product In
                        </a>
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-up"></i></div>
                            Product Out
                        </a>
                        <a class="nav-link" href="logout.php">Logout</a>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Stock Product</h1>
                    <div class="card mb-4 bg-secondary text-light">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Add Product
                            </button>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple" class="table table-dark table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Product ID</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Stock</th>
                                        <th>Selling Price</th>
                                        <th>Total Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = mysqli_query($conn, "SELECT * FROM stock");
                                    while ($data = mysqli_fetch_array($get)) {
                                        $idproduct = $data['idproduct'];
                                        $productname = $data['productname'];
                                        $category = $data['description'];
                                        $stock = $data['stock'];
                                        $harga_jual = $data['harga_jual'];
                                        $total = $stock * $harga_jual;
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($idproduct); ?></td>
                                        <td><?= htmlspecialchars($productname); ?></td>
                                        <td><?= htmlspecialchars($category); ?></td>
                                        <td><?= htmlspecialchars($stock); ?></td>
                                        <td>Rp<?= number_format($harga_jual, 0, ',', '.'); ?></td>
                                        <td>Rp<?= number_format($total, 0, ',', '.'); ?></td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#edit<?= $idproduct; ?>">Edit</button>
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#delete<?= $idproduct; ?>">Delete</button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="edit<?= $idproduct; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content bg-dark text-light">
                                                <form method="post">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Edit Product</h4>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="idproduct" value="<?= $idproduct; ?>">
                                                        <input type="text" name="productname" value="<?= $productname; ?>"
                                                            class="form-control" required>
                                                        <br>
                                                        <select name="description" class="form-control" required>
                                                            <option value="Snack" <?= $category == 'Snack' ? 'selected' : ''; ?>>Snack</option>
                                                            <option value="Drink" <?= $category == 'Drink' ? 'selected' : ''; ?>>Drink</option>
                                                            <option value="Electronic" <?= $category == 'Electronic' ? 'selected' : ''; ?>>Electronic</option>
                                                            <option value="Toiletries" <?= $category == 'Toiletries' ? 'selected' : ''; ?>>Toiletries</option>
                                                            <option value="Drugs" <?= $category == 'Drugs' ? 'selected' : ''; ?>>Drugs</option>
                                                        </select>
                                                        <br>
                                                        <input type="number" name="stock" value="<?= $stock; ?>" class="form-control" required>
                                                        <br>
                                                        <input type="number" name="harga_jual" value="<?= $harga_jual; ?>" class="form-control" required>
                                                        <br>
                                                        <button type="submit" class="btn btn-primary" name="updateproduct">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Delete -->
                                    <div class="modal fade" id="delete<?= $idproduct; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content bg-dark text-light">
                                                <form method="post">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Delete Product</h4>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Yakin ingin menghapus <b><?= $productname; ?></b>?
                                                        <input type="hidden" name="idproduct" value="<?= $idproduct; ?>">
                                                        <br><br>
                                                        <button type="submit" class="btn btn-danger" name="deleteproduct">Hapus</button>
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
                </div>
            </main>

            <footer class="py-4 bg-dark mt-auto text-light">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; SmartMart 2025</div>
                        <div>
                            <a href="#" class="text-light">Privacy Policy</a> &middot;
                            <a href="#" class="text-light">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Modal Add Product -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-light">
                <form method="post">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Product</h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="productname" placeholder="Product Name" class="form-control" required>
                        <br>
                        <select name="description" class="form-control" required>
                            <option value="" disabled selected>Category</option>
                            <option value="Snack">Snack</option>
                            <option value="Drink">Drink</option>
                            <option value="Electronic">Electronic</option>
                            <option value="Toiletries">Toiletries</option>
                            <option value="Drugs">Drugs</option>
                        </select>
                        <br>
                        <input type="number" name="harga_jual" class="form-control" placeholder="Selling Price" required>
                        <br>
                        <button type="submit" class="btn btn-primary" name="addnewproduct">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Simple DataTables JS -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

    <script>
        // Initialize DataTable without pagination and entries per page selector
        const dataTable = new simpleDatatables.DataTable("#datatablesSimple", {
            perPage: 10000,      // Set very high limit so all rows show
            perPageSelect: false,
            searchable: true,
            fixedHeight: false,
            sortable: true,
            labels: {
                placeholder: "Search...",
                noRows: "No entries to display",
                info: "Showing {start} to {end} of {rows} entries",
            },
        });
    </script>

    <!-- Custom scripts -->
    <script src="js/scripts.js"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>

</html>
