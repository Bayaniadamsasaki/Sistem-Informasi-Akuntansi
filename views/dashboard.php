<?php
require_once 'controllers/ProductController.php';
require_once 'controllers/SalesController.php';
require_once 'controllers/PurchaseController.php';
require_once 'controllers/ReportController.php';

$productController = new ProductController();
$salesController = new SalesController();
$purchaseController = new PurchaseController();
$reportController = new ReportController();


error_log("Loading dashboard data...");


$products = $productController->getAllProducts();
error_log("Total products: " . count($products));

$lowStockProducts = array_filter($products, function($product) {
    return $product['stock'] <= 5; 
});
error_log("Low stock products: " . count($lowStockProducts));


$today = date('Y-m-d');
error_log("Getting sales for date: " . $today);
$todaySales = $salesController->getSalesReport($today . ' 00:00:00', $today . ' 23:59:59');
error_log("Today's sales count: " . count($todaySales));
$todaySalesTotal = array_sum(array_column($todaySales, 'total'));
error_log("Today's sales total: " . $todaySalesTotal);


error_log("Getting purchases for date: " . $today);
$todayPurchases = $purchaseController->getPurchasesReport($today . ' 00:00:00', $today . ' 23:59:59');
error_log("Today's purchases count: " . count($todayPurchases));
$todayPurchasesTotal = array_sum(array_column($todayPurchases, 'total'));
error_log("Today's purchases total: " . $todayPurchasesTotal);

// Hitung laba bersih hari ini
$todayProfitLoss = $reportController->getProfitLossReport($today, $today);
$todayNetProfit = $todayProfitLoss['net_profit'];
$todayProfitMargin = $reportController->getProfitMargin($today, $today);
error_log("Today's net profit: " . $todayNetProfit);
?>

<!-- Alert Status Laba Bersih -->
<?php if ($todayNetProfit < 0): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Bisnis mengalami kerugian hari ini sebesar 
        <strong>Rp <?= number_format(abs($todayNetProfit), 0, ',', '.') ?></strong>. 
        <a href="index.php?page=profit_analysis" class="alert-link">Lihat analisis detail</a> untuk evaluasi lebih lanjut.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($todayProfitMargin['net_margin'] < 5): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Info:</strong> Margin laba bersih hari ini rendah (<?= number_format($todayProfitMargin['net_margin'], 1) ?>%). 
        Pertimbangkan untuk <a href="index.php?page=profit_analysis" class="alert-link">menganalisis profitabilitas</a> 
        dan mengoptimalkan strategi bisnis.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($todayNetProfit > 0 && $todayProfitMargin['net_margin'] >= 15): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-thumbs-up me-2"></i>
        <strong>Excellent!</strong> Hari ini bisnis meraih laba bersih yang sangat baik sebesar 
        <strong>Rp <?= number_format($todayNetProfit, 0, ',', '.') ?></strong> 
        dengan margin <?= number_format($todayProfitMargin['net_margin'], 1) ?>%.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Card Penjualan Hari Ini -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Penjualan Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($todaySalesTotal, 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Pembelian Hari Ini -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Pembelian Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($todayPurchasesTotal, 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Laba Bersih Hari Ini -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Laba Bersih Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold <?= $todayNetProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $todayNetProfit >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($todayNetProfit), 0, ',', '.') ?>
                        </div>
                        <div class="text-xs text-gray-600 mt-1">
                            <a href="index.php?page=profit_analysis" class="text-decoration-none">
                                <i class="fas fa-chart-line"></i> Lihat Analisis Detail
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Produk -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Jumlah Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($products) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row untuk Analisis Laba -->
<div class="row">
    <!-- Card Margin Laba Kotor -->
    <div class="col-md-4 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Margin Laba Kotor Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($todayProfitMargin['gross_margin'], 1) ?>%
                        </div>
                        <div class="text-xs text-gray-600">
                            Rp <?= number_format($todayProfitMargin['gross_profit'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Margin Laba Bersih -->
    <div class="col-md-4 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Margin Laba Bersih Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold <?= $todayProfitMargin['net_margin'] >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($todayProfitMargin['net_margin'], 1) ?>%
                        </div>
                        <div class="text-xs text-gray-600">
                            <?= $todayNetProfit >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($todayNetProfit), 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-pie fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Status Profit -->
    <div class="col-md-4 mb-4">
        <div class="card border-left-<?= $todayNetProfit >= 0 ? 'success' : 'danger' ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $todayNetProfit >= 0 ? 'success' : 'danger' ?> text-uppercase mb-1">
                            Status Bisnis Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-<?= $todayNetProfit >= 0 ? 'success' : 'danger' ?>">
                            <?= $todayNetProfit >= 0 ? 'UNTUNG' : 'RUGI' ?>
                        </div>
                        <div class="text-xs text-gray-600">
                            <?php if ($todayProfitMargin['net_margin'] >= 20): ?>
                                Margin Sangat Baik
                            <?php elseif ($todayProfitMargin['net_margin'] >= 10): ?>
                                Margin Baik
                            <?php elseif ($todayProfitMargin['net_margin'] >= 5): ?>
                                Margin Cukup
                            <?php elseif ($todayProfitMargin['net_margin'] >= 0): ?>
                                Margin Rendah
                            <?php else: ?>
                                Perlu Evaluasi
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-<?= $todayNetProfit >= 0 ? 'thumbs-up' : 'exclamation-triangle' ?> fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produk dengan Stok Rendah -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Produk dengan Stok Rendah</h6>
            </div>
            <div class="card-body">
                <?php if (count($lowStockProducts) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Stok</th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lowStockProducts as $product): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= $product['name'] ?></div>
                                            <small class="text-muted"><?= $product['code'] ?? '-' ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger"><?= $product['stock'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= $product['unit'] ?? 'pcs' ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center">Tidak ada produk dengan stok rendah.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Penjualan Terbaru</h6>
            </div>
            <div class="card-body">
                <?php if (count($todaySales) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($todaySales, 0, 5) as $sale): ?>
                                    <tr>
                                        <td><?= $sale['id'] ?></td>
                                        <td><?= $sale['customer_name'] ?></td>
                                        <td>Rp <?= number_format($sale['total'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($sale['status'] == 'completed'): ?>
                                                <span class="badge bg-success">Selesai</span>
                                            <?php elseif ($sale['status'] == 'pending'): ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= $sale['status'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center">Tidak ada penjualan hari ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Pembelian Terbaru -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Pembelian Terbaru</h6>
            </div>
            <div class="card-body">
                <?php if (count($todayPurchases) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Supplier</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($todayPurchases, 0, 5) as $purchase): ?>
                                    <tr>
                                        <td><?= $purchase['id'] ?></td>
                                        <td><?= $purchase['supplier_name'] ?></td>
                                        <td>Rp <?= number_format($purchase['total'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($purchase['status'] == 'completed'): ?>
                                                <span class="badge bg-success">Selesai</span>
                                            <?php elseif ($purchase['status'] == 'pending'): ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= $purchase['status'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center">Tidak ada pembelian hari ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access Financial Reports -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-gradient-primary text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-chart-bar me-2"></i>Quick Access - Laporan Keuangan
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="d-grid">
                            <a href="index.php?page=profit_analysis" class="btn btn-outline-success btn-lg">
                                <i class="fas fa-coins fa-2x mb-2"></i><br>
                                <strong>Analisis Laba Bersih</strong><br>
                                <small class="text-muted">Profit & Loss Analysis</small>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-grid">
                            <a href="index.php?page=balance_sheet" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-balance-scale fa-2x mb-2"></i><br>
                                <strong>Neraca</strong><br>
                                <small class="text-muted">Balance Sheet & Financial Position</small>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-grid">
                            <a href="index.php?page=reports" class="btn btn-outline-info btn-lg">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                                <strong>Laporan Lengkap</strong><br>
                                <small class="text-muted">Comprehensive Reports</small>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <i class="fas fa-info-circle me-3"></i>
                            <div>
                                <strong>Tips:</strong> Gunakan analisis laba bersih untuk memantau profitabilitas dan neraca untuk melihat posisi keuangan perusahaan. 
                                Periksa kedua laporan secara rutin untuk memastikan kesehatan finansial bisnis Anda.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
