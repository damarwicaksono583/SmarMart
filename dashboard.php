<?php
include 'function.php';

// Ambil data stok
$dataProduk = [];
$dataStok = [];

$q1 = mysqli_query($conn, "SELECT productname, stock FROM stock");
while ($r = mysqli_fetch_assoc($q1)) {
    $dataProduk[] = $r['productname'];
    $dataStok[] = $r['stock'];
}

// Barang masuk
$tglMasuk = [];
$qtyMasuk = [];

$q2 = mysqli_query($conn, "SELECT DATE(date) as tgl, SUM(qty) as total FROM comein GROUP BY DATE(date)");
while ($r = mysqli_fetch_assoc($q2)) {
    $tglMasuk[] = $r['tgl'];
    $qtyMasuk[] = $r['total'];
}

// Barang keluar
$tglKeluar = [];
$qtyKeluar = [];

$q3 = mysqli_query($conn, "SELECT DATE(date) as tgl, SUM(qty) as total FROM comeout GROUP BY DATE(date)");
while ($r = mysqli_fetch_assoc($q3)) {
    $tglKeluar[] = $r['tgl'];
    $qtyKeluar[] = $r['total'];
}

// Ambil data produk stok habis/kurang dari 5 untuk notifikasi
$notifStok = mysqli_query($conn, "SELECT productname, stock FROM stock WHERE stock <= 5");
$stokHabis = [];
while ($row = mysqli_fetch_assoc($notifStok)) {
    $stokHabis[] = $row;
}

// Gabungkan semua tanggal dari barang masuk dan keluar
$allDates = array_unique(array_merge($tglMasuk, $tglKeluar));
sort($allDates);

// Normalisasi data masuk
$masukMap = array_fill_keys($allDates, 0);
foreach ($tglMasuk as $index => $tgl) {
    $masukMap[$tgl] = $qtyMasuk[$index];
}
$qtyMasukNormalized = array_values($masukMap);

// Normalisasi data keluar
$keluarMap = array_fill_keys($allDates, 0);
foreach ($tglKeluar as $index => $tgl) {
    $keluarMap[$tgl] = $qtyKeluar[$index];
}
$qtyKeluarNormalized = array_values($keluarMap);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Particles.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <style>
        /* Particles background container */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1; /* belakang semua konten */
            background: linear-gradient(to right, #e0eafc, #cfdef3);
        }

        /* Light Theme (default) */
        body.light-theme {
            color: #212529;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        body.light-theme .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            background-color: rgba(255, 255, 255, 0.9);
            color: #212529;
        }
        body.light-theme .card-header {
            font-weight: bold;
            background-color: #f8f9fa;
            border-radius: 16px 16px 0 0;
            color: #212529;
        }
        body.light-theme .modal-content {
            border-radius: 16px;
            background-color: #fff;
            color: #212529;
        }
        body.light-theme .list-group-item-danger {
            background-color: #f8d7da;
            color: #842029;
        }

        /* Dark Theme */
        body.dark-theme {
            background: #121212;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        body.dark-theme #particles-js {
            background: #121212;
        }
        body.dark-theme .card {
            border: none;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            background-color: rgba(30, 30, 30, 0.9);
            color: #e0e0e0;
        }
        body.dark-theme .card-header {
            font-weight: bold;
            background-color: #2c2c2c;
            border-radius: 16px 16px 0 0;
            color: #e0e0e0;
        }
        body.dark-theme .modal-content {
            border-radius: 16px;
            background-color: #2c2c2c;
            color: #e0e0e0;
        }
        body.dark-theme .list-group-item-danger {
            background-color: #8b1c1c;
            color: #ffdede;
        }

        /* Scroll bar for list-group */
        .list-group {
            max-height: 200px;
            overflow-y: auto;
        }

        /* Toggle switch */
        .form-check.form-switch {
            user-select: none;
        }

        /* Container main content agar tidak tertutup partikel */
        .container.py-4 {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body class="light-theme">

<!-- Particles container -->
<div id="particles-js"></div>

<div class="container py-4">
    <div class="d-flex align-items-center mb-3">
        <a href="index.php" class="btn btn-primary me-3">
            <i class="bi bi-house-door-fill"></i> Beranda
        </a>
        <h2 class="mb-0">📊 Dashboard Stock SmartMart</h2>

        <!-- Toggle Switch untuk tema -->
        <div class="form-check form-switch ms-auto">
            <input class="form-check-input" type="checkbox" id="themeToggle">
            <label class="form-check-label" for="themeToggle">Dark Mode</label>
        </div>
    </div>

    <!-- Grafik Stok -->
    <div class="card mb-4">
        <div class="card-header">📦 Stok Now</div>
        <div class="card-body">

            <!-- Sorting controls -->
            <div class="mb-3 d-flex align-items-center">
                <label for="sortOrder" class="form-label me-2 mb-0">Urutkan Stok:</label>
                <select id="sortOrder" class="form-select w-auto">
                    <option value="desc" selected>Terbanyak ke Tersedikit</option>
                    <option value="asc">Tersedikit ke Terbanyak</option>
                </select>
            </div>

            <canvas id="stokChart" height="120"></canvas>
        </div>
    </div>

    <!-- Grafik Masuk/Keluar -->
    <div class="card mb-4">
        <div class="card-header">🔄 Grafik Product Come In and Out</div>
        <div class="card-body">
            <canvas id="flowChart" height="140"></canvas>
        </div>
    </div>

    <!-- Peringatan stok rendah -->
    <div class="card">
        <div class="card-header">⚠️ Product at Low Stock (&lt; 10)</div>
        <div class="card-body">
            <ul class="list-group">
                <?php
                $low = mysqli_query($conn, "SELECT productname, stock FROM stock WHERE stock < 10");
                if (mysqli_num_rows($low) == 0) {
                    echo "<li class='list-group-item'>Tidak ada produk dengan stok rendah saat ini.</li>";
                } else {
                    while ($row = mysqli_fetch_assoc($low)) {
                        echo "<li class='list-group-item list-group-item-danger'>
                            {$row['productname']} - stok: {$row['stock']}
                        </li>";
                    }
                }
                ?>
            </ul>
        </div>
    </div>
</div>

<!-- Modal Notifikasi Stok -->
<div class="modal fade" id="stokHabisModal" tabindex="-1" aria-labelledby="stokHabisLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="stokHabisLabel">⚠️ Alert Low Stock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul>
          <?php foreach ($stokHabis as $item): ?>
            <li><strong><?= htmlspecialchars($item['productname']) ?></strong> - stok: <?= $item['stock'] ?></li>
          <?php endforeach; ?>
        </ul>
        <?php if (count($stokHabis) === 0): ?>
          <p>Tidak ada produk dengan stok rendah saat ini.</p>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Data asli dari PHP (global)
    const produkLabels = <?php echo json_encode($dataProduk); ?>;
    const produkStock = <?php echo json_encode($dataStok); ?>;

    const ctxStok = document.getElementById('stokChart').getContext('2d');

    let stokChart;

    // Fungsi sortir data stok dan produk
    function sortStokData(order = 'desc') {
        // Gabungkan jadi array objek supaya mudah sortir
        const combined = produkLabels.map((label, i) => ({
            productname: label,
            stock: produkStock[i]
        }));

        combined.sort((a, b) => {
            return order === 'asc' ? a.stock - b.stock : b.stock - a.stock;
        });

        // Pisahkan kembali ke dua array
        return {
            labels: combined.map(item => item.productname),
            data: combined.map(item => item.stock)
        };
    }

    // Fungsi render chart stok dengan data tersortir
    function renderStokChart(order = 'desc') {
        const sorted = sortStokData(order);

        // Hapus chart lama jika ada
        if (stokChart) {
            stokChart.destroy();
        }

        stokChart = new Chart(ctxStok, {
            type: 'bar',
            data: {
                labels: sorted.labels,
                datasets: [{
                    label: 'Stok',
                    data: sorted.data,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                }
            }
        });
    }

    // Chart Barang Masuk/Keluar
    const ctxFlow = document.getElementById('flowChart').getContext('2d');
    const flowChart = new Chart(ctxFlow, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($allDates); ?>,
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: <?php echo json_encode($qtyMasukNormalized); ?>,
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.4)',
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3,
                    borderWidth: 2,
                },
                {
                    label: 'Barang Keluar',
                    data: <?php echo json_encode($qtyKeluarNormalized); ?>,
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.4)',
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3,
                    borderWidth: 2,
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            }
        }
    });

    // Jalankan saat DOM siap
    document.addEventListener('DOMContentLoaded', () => {
        // Render grafik stok default urutan desc (terbanyak ke tersedikit)
        renderStokChart('desc');

        // Toggle sorting order stok
        const sortOrderSelect = document.getElementById('sortOrder');
        sortOrderSelect.addEventListener('change', (e) => {
            renderStokChart(e.target.value);
        });

        // Dark mode toggle
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;

        // Load preferensi tema dari localStorage
        const savedTheme = localStorage.getItem('theme') || 'light';
        body.className = savedTheme + '-theme';
        themeToggle.checked = savedTheme === 'dark';

        themeToggle.addEventListener('change', () => {
            if (themeToggle.checked) {
                body.className = 'dark-theme';
                localStorage.setItem('theme', 'dark');
            } else {
                body.className = 'light-theme';
                localStorage.setItem('theme', 'light');
            }
        });

        // Tampilkan modal stok habis jika ada produk stok <= 5
        <?php if (count($stokHabis) > 0): ?>
        const stokModal = new bootstrap.Modal(document.getElementById('stokHabisModal'));
        stokModal.show();
        <?php endif; ?>
    });

    // Init particles.js
    particlesJS('particles-js', {
        "particles": {
            "number": { "value": 50, "density": { "enable": true, "value_area": 800 } },
            "color": { "value": "#007bff" },
            "shape": {
                "type": "circle",
                "stroke": { "width": 0, "color": "#000" },
                "polygon": { "nb_sides": 5 }
            },
            "opacity": { "value": 0.4, "random": true },
            "size": { "value": 4, "random": true },
            "line_linked": { "enable": true, "distance": 120, "color": "#007bff", "opacity": 0.3, "width": 1 },
            "move": { "enable": true, "speed": 3, "direction": "none", "random": false, "straight": false, "bounce": false, "attract": { "enable": false } }
        },
        "interactivity": {
            "detect_on": "canvas",
            "events": {
                "onhover": { "enable": true, "mode": "grab" },
                "onclick": { "enable": true, "mode": "push" },
                "resize": true
            },
            "modes": {
                "grab": { "distance": 150, "line_linked": { "opacity": 0.5 } },
                "push": { "particles_nb": 4 }
            }
        },
        "retina_detect": true
    });
</script>

</body>
</html>
