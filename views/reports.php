<?php
require_once 'controllers/ReportController.php';

$reportController = new ReportController();

// Default date range (bulan ini)
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Ambil data laporan
$salesReport = $reportController->getSalesReport($startDate . ' 00:00:00', $endDate . ' 23:59:59');
$purchasesReport = $reportController->getPurchasesReport($startDate . ' 00:00:00', $endDate . ' 23:59:59');
$inventoryReport = $reportController->getInventoryReport();
$receivablesReport = $reportController->getReceivablesReport();
$profitLossReport = $reportController->getProfitLossReport($startDate, $endDate);
$cashFlowReport = $reportController->getCashFlowReport($startDate, $endDate);

// Hitung total
$totalSales = array_sum(array_column($salesReport, 'total'));
$totalPurchases = array_sum(array_column($purchasesReport, 'total'));
$totalReceivables = array_sum(array_column($receivablesReport, 'amount'));

// Ambil data trend laba bersih bulanan
$currentYear = date('Y');
$monthlyNetProfitData = $reportController->getMonthlyNetProfitReport($currentYear);

// Ambil data untuk analisis laba bersih dan neraca
$balanceSheet = $reportController->getBalanceSheet($endDate);
$financialRatios = $reportController->getFinancialRatios($endDate);

// Analisis trend laba bersih
$profitAnalysis = [];
if (count($monthlyNetProfitData) >= 2) {
    $lastMonth = end($monthlyNetProfitData);
    $prevMonth = prev($monthlyNetProfitData);
    
    $profitGrowth = $prevMonth['net_profit'] != 0 ? 
        (($lastMonth['net_profit'] - $prevMonth['net_profit']) / abs($prevMonth['net_profit'])) * 100 : 0;
    
    $profitAnalysis = [
        'current_month' => $lastMonth['net_profit'],
        'previous_month' => $prevMonth['net_profit'],
        'growth_percentage' => $profitGrowth,
        'trend' => $profitGrowth > 0 ? 'naik' : ($profitGrowth < 0 ? 'turun' : 'stabil')
    ];
}
?>

<style>
.profit-trend-chart {
    height: 300px;
}

/* Print Styles */
.print-only {
    display: none;
}

@media print {
    body { 
        -webkit-print-color-adjust: exact !important; 
        print-color-adjust: exact !important; 
        color-adjust: exact !important;
        font-size: 12px !important;
    }
    
    .print-only {
        display: block !important;
    }
    
    .no-print {
        display: none !important;
    }
    
    .no-break {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }
    
    .card {
        border: 1px solid #ddd !important;
        margin-bottom: 1rem !important;
        page-break-inside: avoid !important;
    }
    
    .card-header {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid #ddd !important;
        padding: 0.75rem !important;
    }
    
    .card-body {
        padding: 1rem !important;
    }
    
    .table {
        border-collapse: collapse !important;
        width: 100% !important;
    }
    
    .table th,
    .table td {
        border: 1px solid #ddd !important;
        padding: 0.5rem !important;
        vertical-align: top !important;
    }
    
    .table-bordered {
        border: 2px solid #ddd !important;
    }
    
    .table thead th {
        background-color: #f8f9fa !important;
        font-weight: bold !important;
        border-bottom: 2px solid #ddd !important;
    }
    
    .table-light {
        background-color: #f8f9fa !important;
    }
    
    .border-left-primary {
        border-left: 4px solid #007bff !important;
    }
    
    .border-left-success {
        border-left: 4px solid #28a745 !important;
    }
    
    .border-left-info {
        border-left: 4px solid #17a2b8 !important;
    }
    
    .border-left-warning {
        border-left: 4px solid #ffc107 !important;
    }
    
    .text-primary {
        color: #007bff !important;
    }
    
    .text-success {
        color: #28a745 !important;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
    
    .text-warning {
        color: #ffc107 !important;
    }
    
    .text-info {
        color: #17a2b8 !important;
    }
    
    .text-custom {
        color: #007bff !important;
    }
    
    .text-gray-800 {
        color: #343a40 !important;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    .font-weight-bold {
        font-weight: bold !important;
    }
    
    .text-uppercase {
        text-transform: uppercase !important;
    }
    
    .text-center {
        text-align: center !important;
    }
    
    .text-right {
        text-align: right !important;
    }
    
    .mb-0 { margin-bottom: 0 !important; }
    .mb-1 { margin-bottom: 0.25rem !important; }
    .mb-2 { margin-bottom: 0.5rem !important; }
    .mb-3 { margin-bottom: 1rem !important; }
    .mb-4 { margin-bottom: 1.5rem !important; }
    
    .mt-3 { margin-top: 1rem !important; }
    .my-3 { margin-top: 1rem !important; margin-bottom: 1rem !important; }
    
    .pl-4 { padding-left: 1.5rem !important; }
    
    .shadow {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
    }
    
    /* Page settings */
    @page {
        size: A4;
        margin: 1cm;
    }
    
    /* Avoid breaking inside elements */
    h1, h2, h3, h4, h5, h6 {
        page-break-after: avoid !important;
    }
}
</style>

<!-- Filter Tanggal -->
<div class="card shadow mb-4 no-print">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-custom">Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <input type="hidden" name="page" value="reports">
            <div class="row">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $startDate ?>">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $endDate ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <button type="button" class="btn btn-success" onclick="printReport()">Cetak</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Header Laporan (untuk print) -->
<div class="print-only mb-4">
    <div class="text-center mb-4">
        <h2 class="font-weight-bold text-primary">TOKO SUPRI</h2>
        <p class="mb-1">Jl. Raya Sukabumi No. 123, Sukabumi 43192</p>
        <p class="mb-1">Telp: (0266) 123456 | Email: info@tokosupri.com</p>
        <hr class="my-3">
        <h4 class="font-weight-bold">LAPORAN KEUANGAN</h4>
        <p class="mb-0">Periode: <?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?></p>
        <p class="small text-muted">Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>
</div>

<!-- Ringkasan Keuangan -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 no-break">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-custom text-uppercase mb-1">
                            Total Penjualan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalSales, 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-success shadow h-100 py-2 no-break">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-custom text-uppercase mb-1">
                            Total Pembelian</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalPurchases, 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-info shadow h-100 py-2 no-break">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-custom text-uppercase mb-1">
                            Laba Kotor</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($profitLossReport['gross_profit'], 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-warning shadow h-100 py-2 no-break">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Laba Bersih (Neto)</div>
                        <div class="h5 mb-0 font-weight-bold <?= $profitLossReport['net_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $profitLossReport['net_profit'] >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($profitLossReport['net_profit']), 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Detail -->
<div class="row">
    <!-- Laporan Penjualan -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4 no-break">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Laporan Penjualan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($salesReport, 0, 10) as $sale): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($sale['date'])) ?></td>
                                    <td><?= $sale['customer_name'] ?></td>
                                    <td>Rp <?= number_format($sale['total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total</th>
                                <th>Rp <?= number_format($totalSales, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Pembelian -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4 no-break">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Laporan Pembelian</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($purchasesReport, 0, 10) as $purchase): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($purchase['date'])) ?></td>
                                    <td><?= $purchase['supplier_name'] ?></td>
                                    <td>Rp <?= number_format($purchase['total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total</th>
                                <th>Rp <?= number_format($totalPurchases, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Laba Rugi Detail -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4 no-break">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Laporan Laba Rugi (<?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?>)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <tbody>
                            <tr class="table-light">
                                <td><strong>PENDAPATAN</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Penjualan</td>
                                <td class="text-right">Rp <?= number_format($profitLossReport['total_sales'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="table-light">
                                <td><strong>HARGA POKOK PENJUALAN (HPP)</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Persediaan Awal</td>
                                <td class="text-right">Rp <?= number_format($profitLossReport['beginning_inventory'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Pembelian</td>
                                <td class="text-right">Rp <?= number_format($profitLossReport['total_purchases'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Persediaan Akhir</td>
                                <td class="text-right">(Rp <?= number_format($profitLossReport['ending_inventory'], 0, ',', '.') ?>)</td>
                            </tr>
                            <tr class="table-secondary">
                                <td class="pl-4"><strong>Total HPP</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($profitLossReport['cogs'], 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr class="table-info">
                                <td><strong>LABA KOTOR</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($profitLossReport['gross_profit'], 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr class="table-light">
                                <td><strong>BIAYA OPERASIONAL</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Biaya Operasional</td>
                                <td class="text-right">Rp <?= number_format($profitLossReport['operational_cost'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="<?= $profitLossReport['net_profit'] >= 0 ? 'table-success' : 'table-danger' ?>">
                                <td><strong>LABA BERSIH (NETO)</strong></td>
                                <td class="text-right">
                                    <strong class="<?= $profitLossReport['net_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $profitLossReport['net_profit'] >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($profitLossReport['net_profit']), 0, ',', '.') ?>
                                    </strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trend Laba Bersih Bulanan -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4 no-break">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-custom">Trend Laba Bersih Bulanan (<?= $currentYear ?>)</h6>
                <button type="button" class="btn btn-success btn-sm" onclick="exportToCSV()">
                    <i class="fas fa-download"></i> Export CSV
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Penjualan</th>
                                <th>Pembelian</th>
                                <th>Laba Kotor</th>
                                <th>Laba Bersih</th>
                                <th>Margin (%)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthlyNetProfitData as $data): ?>
                                <?php 
                                    $netMargin = $data['sales'] > 0 ? ($data['net_profit'] / $data['sales']) * 100 : 0;
                                ?>
                                <tr>
                                    <td><?= $data['month'] ?></td>
                                    <td>Rp <?= number_format($data['sales'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($data['purchases'], 0, ',', '.') ?></td>
                                    <td class="<?= $data['gross_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $data['gross_profit'] >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($data['gross_profit']), 0, ',', '.') ?>
                                    </td>
                                    <td class="<?= $data['net_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <strong>
                                            <?= $data['net_profit'] >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($data['net_profit']), 0, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td class="<?= $netMargin >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= number_format($netMargin, 1) ?>%
                                    </td>
                                    <td>
                                        <?php if ($data['net_profit'] >= 0): ?>
                                            <span class="badge bg-success">Untung</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rugi</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($netMargin >= 20): ?>
                                            <span class="badge bg-primary">Margin Excellent</span>
                                        <?php elseif ($netMargin >= 10): ?>
                                            <span class="badge bg-info">Margin Baik</span>
                                        <?php elseif ($netMargin >= 5): ?>
                                            <span class="badge bg-warning">Margin Cukup</span>
                                        <?php elseif ($netMargin >= 0): ?>
                                            <span class="badge bg-secondary">Margin Rendah</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary">
                                <th>Total/Rata-rata</th>
                                <th>Rp <?= number_format(array_sum(array_column($monthlyNetProfitData, 'sales')), 0, ',', '.') ?></th>
                                <th>Rp <?= number_format(array_sum(array_column($monthlyNetProfitData, 'purchases')), 0, ',', '.') ?></th>
                                <th class="<?= array_sum(array_column($monthlyNetProfitData, 'gross_profit')) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?php $totalGrossProfit = array_sum(array_column($monthlyNetProfitData, 'gross_profit')); ?>
                                    <?= $totalGrossProfit >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($totalGrossProfit), 0, ',', '.') ?>
                                </th>
                                <th class="<?= array_sum(array_column($monthlyNetProfitData, 'net_profit')) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?php $totalNetProfit = array_sum(array_column($monthlyNetProfitData, 'net_profit')); ?>
                                    <strong>
                                        <?= $totalNetProfit >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($totalNetProfit), 0, ',', '.') ?>
                                    </strong>
                                </th>
                                <th class="<?= $totalNetProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?php 
                                        $totalSalesYear = array_sum(array_column($monthlyNetProfitData, 'sales'));
                                        $avgMargin = $totalSalesYear > 0 ? ($totalNetProfit / $totalSalesYear) * 100 : 0;
                                    ?>
                                    <?= number_format($avgMargin, 1) ?>%
                                </th>
                                <th>
                                    <?php if ($totalNetProfit >= 0): ?>
                                        <span class="badge bg-success">Untung</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Rugi</span>
                                    <?php endif; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Analisis Laba Bersih -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4 no-break">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Analisis Laba Bersih</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Analisis Trend -->
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-primary mb-3">Analisis Trend Bulanan</h6>
                        <?php if (!empty($profitAnalysis)): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Laba Bulan Ini:</span>
                                    <span class="font-weight-bold <?= $profitAnalysis['current_month'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $profitAnalysis['current_month'] >= 0 ? 'Rp ' : '-Rp ' ?>
                                        <?= number_format(abs($profitAnalysis['current_month']), 0, ',', '.') ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Laba Bulan Lalu:</span>
                                    <span class="font-weight-bold <?= $profitAnalysis['previous_month'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $profitAnalysis['previous_month'] >= 0 ? 'Rp ' : '-Rp ' ?>
                                        <?= number_format(abs($profitAnalysis['previous_month']), 0, ',', '.') ?>
                                    </span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span>Pertumbuhan:</span>
                                    <span class="font-weight-bold <?= $profitAnalysis['growth_percentage'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $profitAnalysis['growth_percentage'] >= 0 ? '+' : '' ?><?= number_format($profitAnalysis['growth_percentage'], 1) ?>%
                                        <span class="badge <?= $profitAnalysis['trend'] == 'naik' ? 'bg-success' : ($profitAnalysis['trend'] == 'turun' ? 'bg-danger' : 'bg-secondary') ?>">
                                            <?= strtoupper($profitAnalysis['trend']) ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Data trend tidak tersedia.</p>
                        <?php endif; ?>
                        
                        <!-- Rekomendasi -->
                        <div class="mt-4">
                            <h6 class="font-weight-bold text-info mb-2">Rekomendasi:</h6>
                            <?php if (!empty($profitAnalysis)): ?>
                                <?php if ($profitAnalysis['trend'] == 'naik'): ?>
                                    <div class="alert alert-success py-2">
                                        <i class="fas fa-thumbs-up"></i> Trend positif! Pertahankan strategi penjualan saat ini.
                                    </div>
                                <?php elseif ($profitAnalysis['trend'] == 'turun'): ?>
                                    <div class="alert alert-warning py-2">
                                        <i class="fas fa-exclamation-triangle"></i> Evaluasi strategi: periksa margin produk dan efisiensi operasional.
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info py-2">
                                        <i class="fas fa-info-circle"></i> Laba stabil. Pertimbangkan strategi untuk meningkatkan penjualan.
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Rasio Keuangan -->
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-primary mb-3">Rasio Keuangan</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tbody>
                                    <tr>
                                        <td>Return on Assets (ROA)</td>
                                        <td class="text-right font-weight-bold <?= $financialRatios['roa'] >= 5 ? 'text-success' : ($financialRatios['roa'] >= 2 ? 'text-warning' : 'text-danger') ?>">
                                            <?= number_format($financialRatios['roa'], 2) ?>%
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Return on Equity (ROE)</td>
                                        <td class="text-right font-weight-bold <?= $financialRatios['roe'] >= 10 ? 'text-success' : ($financialRatios['roe'] >= 5 ? 'text-warning' : 'text-danger') ?>">
                                            <?= number_format($financialRatios['roe'], 2) ?>%
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Current Ratio</td>
                                        <td class="text-right font-weight-bold <?= $financialRatios['current_ratio'] >= 1.5 ? 'text-success' : ($financialRatios['current_ratio'] >= 1 ? 'text-warning' : 'text-danger') ?>">
                                            <?= number_format($financialRatios['current_ratio'], 2) ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Debt to Equity</td>
                                        <td class="text-right font-weight-bold <?= $financialRatios['debt_to_equity'] <= 0.5 ? 'text-success' : ($financialRatios['debt_to_equity'] <= 1 ? 'text-warning' : 'text-danger') ?>">
                                            <?= number_format($financialRatios['debt_to_equity'], 2) ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Status Kesehatan -->
                        <div class="mt-3">
                            <h6 class="font-weight-bold text-info mb-2">Kesehatan Keuangan:</h6>
                            <?php
                                $healthScore = 0;
                                if ($financialRatios['roa'] >= 5) $healthScore++;
                                if ($financialRatios['roe'] >= 10) $healthScore++;
                                if ($financialRatios['current_ratio'] >= 1.5) $healthScore++;
                                if ($financialRatios['debt_to_equity'] <= 0.5) $healthScore++;
                            ?>
                            
                            <?php if ($healthScore >= 3): ?>
                                <span class="badge bg-success">SANGAT SEHAT</span>
                            <?php elseif ($healthScore >= 2): ?>
                                <span class="badge bg-info">SEHAT</span>
                            <?php elseif ($healthScore >= 1): ?>
                                <span class="badge bg-warning">PERLU PERHATIAN</span>
                            <?php else: ?>
                                <span class="badge bg-danger">PERLU PERBAIKAN</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Neraca Keuangan -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4 no-break">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Neraca Keuangan per <?= date('d/m/Y', strtotime($endDate)) ?></h6>
                <?php if (!$balanceSheet['keseimbangan']['seimbang']): ?>
                    <small class="text-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Neraca tidak seimbang (selisih: Rp <?= number_format(abs($balanceSheet['keseimbangan']['selisih']), 0, ',', '.') ?>)
                    </small>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- ASET -->
                    <div class="col-md-6">
                        <h5 class="font-weight-bold text-primary mb-3">ASET</h5>
                        
                        <!-- Aset Lancar -->
                        <div class="card mb-3">
                            <div class="card-header py-2 bg-light">
                                <h6 class="mb-0 font-weight-bold">Aset Lancar</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between">
                                    <span>Kas</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['kas'], 0, ',', '.') ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Piutang Usaha</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['piutang_usaha'], 0, ',', '.') ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Persediaan</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['persediaan'], 0, ',', '.') ?></span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <strong>Total Aset Lancar</strong>
                                    <strong class="text-primary">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['total'], 0, ',', '.') ?></strong>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Aset Tetap -->
                        <div class="card mb-3">
                            <div class="card-header py-2 bg-light">
                                <h6 class="mb-0 font-weight-bold">Aset Tetap</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between">
                                    <span>Peralatan & Perlengkapan</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['aset']['aset_tetap'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Aset -->
                        <div class="card bg-primary text-white">
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between">
                                    <strong>TOTAL ASET</strong>
                                    <strong>Rp <?= number_format($balanceSheet['aset']['total_aset'], 0, ',', '.') ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- KEWAJIBAN & MODAL -->
                    <div class="col-md-6">
                        <h5 class="font-weight-bold text-success mb-3">KEWAJIBAN & MODAL</h5>
                        
                        <!-- Kewajiban -->
                        <div class="card mb-3">
                            <div class="card-header py-2 bg-light">
                                <h6 class="mb-0 font-weight-bold">Kewajiban</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between">
                                    <span>Hutang Usaha</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['kewajiban']['hutang_usaha'], 0, ',', '.') ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Hutang Lainnya</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['kewajiban']['hutang_lainnya'], 0, ',', '.') ?></span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <strong>Total Kewajiban</strong>
                                    <strong class="text-danger">Rp <?= number_format($balanceSheet['kewajiban']['total_kewajiban'], 0, ',', '.') ?></strong>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Modal -->
                        <div class="card mb-3">
                            <div class="card-header py-2 bg-light">
                                <h6 class="mb-0 font-weight-bold">Modal</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between">
                                    <span>Modal Awal</span>
                                    <span class="font-weight-bold">Rp <?= number_format($balanceSheet['modal']['modal_awal'], 0, ',', '.') ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Laba Ditahan</span>
                                    <span class="font-weight-bold <?= $balanceSheet['modal']['laba_ditahan'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $balanceSheet['modal']['laba_ditahan'] >= 0 ? 'Rp ' : '-Rp ' ?>
                                        <?= number_format(abs($balanceSheet['modal']['laba_ditahan']), 0, ',', '.') ?>
                                    </span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <strong>Total Modal</strong>
                                    <strong class="text-success">Rp <?= number_format($balanceSheet['modal']['total_modal'], 0, ',', '.') ?></strong>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Pasiva -->
                        <div class="card bg-success text-white">
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between">
                                    <strong>TOTAL KEWAJIBAN & MODAL</strong>
                                    <strong>Rp <?= number_format($balanceSheet['keseimbangan']['total_pasiva'], 0, ',', '.') ?></strong>
                                </div>
                                <?php if ($balanceSheet['keseimbangan']['seimbang']): ?>
                                    <small><i class="fas fa-check-circle"></i> Neraca Seimbang</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Stok -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Laporan Stok Produk</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="inventoryTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Nilai Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inventoryReport as $product): ?>
                                <tr>
                                    <td><?= $product['name'] ?></td>
                                    <td>Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                                    <td><?= $product['stock'] ?></td>
                                    <td>Rp <?= number_format($product['price'] * $product['stock'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if ($product['stock'] <= 5): ?>
                                            <span class="badge bg-danger">Stok Rendah</span>
                                        <?php elseif ($product['stock'] <= 10): ?>
                                            <span class="badge bg-warning">Perlu Restock</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Stok Aman</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#inventoryTable').DataTable();
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    // Add highlight effect for profit/loss rows
    $('.table tbody tr').each(function() {
        var netProfitCell = $(this).find('td:nth-child(5)');
        if (netProfitCell.hasClass('text-success')) {
            $(this).addClass('table-light');
        } else if (netProfitCell.hasClass('text-danger')) {
            $(this).addClass('table-light');
        }
    });
});

function printReport() {
    window.print();
}

function exportToCSV() {
    // Simple CSV export function for profit data
    var csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Bulan,Penjualan,Pembelian,Laba Kotor,Laba Bersih,Margin\n";
    
    <?php foreach ($monthlyNetProfitData as $data): ?>
        <?php $netMargin = $data['sales'] > 0 ? ($data['net_profit'] / $data['sales']) * 100 : 0; ?>
        csvContent += "<?= $data['month'] ?>,<?= $data['sales'] ?>,<?= $data['purchases'] ?>,<?= $data['gross_profit'] ?>,<?= $data['net_profit'] ?>,<?= number_format($netMargin, 1) ?>\n";
    <?php endforeach; ?>
    
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "laporan_laba_bersih_<?= $currentYear ?>.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<style>
/* Print styles yang diperbaiki */
@media print {
    @page { 
        margin: 15mm; 
        size: A4; 
    }
    
    * {
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
        color: #000 !important;
        background: white !important;
    }
    
    /* Hide unnecessary elements */
    .btn, .card-header .btn, .no-print {
        display: none !important;
    }
    
    /* Report header styling */
    .report-header {
        text-align: center !important;
        margin-bottom: 2rem !important;
        padding-bottom: 1rem !important;
        border-bottom: 2px solid #007bff !important;
    }
    
    .report-header h1 {
        font-size: 28px !important;
        font-weight: 700 !important;
        color: #007bff !important;
        margin-bottom: 0.5rem !important;
    }
    
    /* Card styling */
    .card {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
        margin-bottom: 1.5rem !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 8px !important;
        box-shadow: none !important;
    }
    
    .card-header {
        background: #f8f9fa !important;
        padding: 1rem !important;
        border-bottom: 1px solid #dee2e6 !important;
        border-radius: 8px 8px 0 0 !important;
    }
    
    .card-header h6 {
        color: #007bff !important;
        font-weight: 600 !important;
        font-size: 16px !important;
        margin: 0 !important;
    }
    
    .card-body {
        padding: 1rem !important;
    }
    
    /* Table styling */
    .table {
        font-size: 11px !important;
        margin-bottom: 0 !important;
    }
    
    .table th {
        background: #007bff !important;
        color: white !important;
        font-weight: 600 !important;
        padding: 0.75rem 0.5rem !important;
        border: 1px solid #0056b3 !important;
    }
    
    .table td {
        padding: 0.5rem !important;
        border: 1px solid #dee2e6 !important;
        vertical-align: middle !important;
    }
    
    .table tbody tr:nth-child(even) {
        background: #f8f9fa !important;
    }
    
    /* Summary cards styling */
    .row .col-xl-3, .row .col-md-6 {
        margin-bottom: 1rem !important;
    }
    
    .border-left-primary {
        border-left: 0.25rem solid #007bff !important;
    }
    
    .border-left-success {
        border-left: 0.25rem solid #28a745 !important;
    }
    
    .border-left-warning {
        border-left: 0.25rem solid #ffc107 !important;
    }
    
    .border-left-info {
        border-left: 0.25rem solid #17a2b8 !important;
    }
    
    /* Text styling */
    .text-xs {
        font-size: 10px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
    }
    
    .h5 {
        font-size: 14px !important;
        font-weight: 700 !important;
    }
    
    /* Icons - hide in print */
    .fas, .fab, .far {
        display: none !important;
    }
    
    /* Badge styling */
    .badge {
        font-size: 10px !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 4px !important;
    }
    
    .badge-success {
        background: #28a745 !important;
        color: white !important;
    }
    
    .badge-warning {
        background: #ffc107 !important;
        color: #212529 !important;
    }
    
    .badge-danger {
        background: #dc3545 !important;
        color: white !important;
    }
    
    /* Page breaks */
    .page-break {
        page-break-before: always !important;
    }
    
    /* Prevent elements from breaking across pages */
    .no-break {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }
}

/* Regular styles */
.table tbody tr:hover {
    background-color: #f5f5f5;
}

.badge {
    font-size: 0.75em;
}

.print-only {
    display: none;
}

@media print {
    .print-only {
        display: block !important;
    }
}
</style>
