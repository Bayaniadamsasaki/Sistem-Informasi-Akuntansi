<?php
require_once 'controllers/ReportController.php';

$reportController = new ReportController();

// Default date range (bulan ini)
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Ambil data analisis laba
$profitLossReport = $reportController->getProfitLossReport($startDate, $endDate);
$profitMargin = $reportController->getProfitMargin($startDate, $endDate);

// Ambil data trend bulanan untuk tahun ini
$currentYear = date('Y');
$monthlyNetProfitData = $reportController->getMonthlyNetProfitReport($currentYear);

// Hitung beberapa metrics tambahan
$totalSalesYear = array_sum(array_column($monthlyNetProfitData, 'sales'));
$totalNetProfitYear = array_sum(array_column($monthlyNetProfitData, 'net_profit'));
$avgMonthlyNetProfit = count($monthlyNetProfitData) > 0 ? $totalNetProfitYear / 12 : 0;

// Hitung profit months vs loss months
$profitMonths = count(array_filter($monthlyNetProfitData, function($data) {
    return $data['net_profit'] > 0;
}));
$lossMonths = 12 - $profitMonths;

// Cari bulan dengan profit tertinggi dan terendah
$maxProfitMonth = null;
$minProfitMonth = null;
$maxProfit = PHP_INT_MIN;
$minProfit = PHP_INT_MAX;

// Pastikan ada data sebelum melakukan pencarian
if (!empty($monthlyNetProfitData)) {
    foreach ($monthlyNetProfitData as $data) {
        if ($data['net_profit'] > $maxProfit) {
            $maxProfit = $data['net_profit'];
            $maxProfitMonth = $data['month'];
        }
        if ($data['net_profit'] < $minProfit) {
            $minProfit = $data['net_profit'];
            $minProfitMonth = $data['month'];
        }
    }
} else {
    // Set default values jika tidak ada data
    $maxProfit = 0;
    $minProfit = 0;
    $maxProfitMonth = 'N/A';
    $minProfitMonth = 'N/A';
}
?>

<!-- Filter Tanggal -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-custom">Analisis Laba Bersih - Filter Periode</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <input type="hidden" name="page" value="profit_analysis">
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
                        <button type="submit" class="btn btn-primary">Analisis</button>
                        <button type="button" class="btn btn-success" onclick="printReport()">Cetak</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Key Performance Indicators -->
<div class="row">
    <!-- Total Laba Bersih Periode -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-<?= $profitLossReport['net_profit'] >= 0 ? 'success' : 'danger' ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $profitLossReport['net_profit'] >= 0 ? 'success' : 'danger' ?> text-uppercase mb-1">
                            Laba Bersih Periode</div>
                        <div class="h5 mb-0 font-weight-bold text-<?= $profitLossReport['net_profit'] >= 0 ? 'success' : 'danger' ?>">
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

    <!-- Margin Laba Bersih -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Margin Laba Bersih</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($profitMargin['net_margin'], 1) ?>%
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rata-rata Laba Bulanan -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Rata-rata Laba/Bulan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $avgMonthlyNetProfit >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($avgMonthlyNetProfit), 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Konsistensi Profit -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Bulan Profit</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $profitMonths ?>/12
                        </div>
                        <div class="text-xs text-gray-600">
                            <?= number_format(($profitMonths/12)*100, 0) ?>% konsistensi
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-trophy fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Analisis Detail Laba Rugi -->
<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Breakdown Laba Rugi (<?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?>)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr class="table-primary">
                                <td><strong>PENJUALAN</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($profitLossReport['total_sales'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong>100%</strong></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Harga Pokok Penjualan (HPP)</td>
                                <td class="text-right">Rp <?= number_format($profitLossReport['cogs'], 0, ',', '.') ?></td>
                                <td class="text-right">
                                    <?= $profitLossReport['total_sales'] > 0 ? number_format(($profitLossReport['cogs'] / $profitLossReport['total_sales']) * 100, 1) : 0 ?>%
                                </td>
                            </tr>
                            <tr class="table-info">
                                <td><strong>LABA KOTOR</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($profitLossReport['gross_profit'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong><?= number_format($profitMargin['gross_margin'], 1) ?>%</strong></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Biaya Operasional</td>
                                <td class="text-right">Rp <?= number_format($profitLossReport['operational_cost'], 0, ',', '.') ?></td>
                                <td class="text-right">
                                    <?= $profitLossReport['total_sales'] > 0 ? number_format(($profitLossReport['operational_cost'] / $profitLossReport['total_sales']) * 100, 1) : 0 ?>%
                                </td>
                            </tr>
                            <tr class="table-<?= $profitLossReport['net_profit'] >= 0 ? 'success' : 'danger' ?>">
                                <td><strong>LABA BERSIH</strong></td>
                                <td class="text-right">
                                    <strong class="<?= $profitLossReport['net_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $profitLossReport['net_profit'] >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($profitLossReport['net_profit']), 0, ',', '.') ?>
                                    </strong>
                                </td>
                                <td class="text-right">
                                    <strong class="<?= $profitMargin['net_margin'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= number_format($profitMargin['net_margin'], 1) ?>%
                                    </strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Insights dan Rekomendasi -->
    <div class="col-md-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Insights & Rekomendasi</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-primary">Status Profitabilitas:</h6>
                    <?php if ($profitMargin['net_margin'] >= 20): ?>
                        <span class="badge bg-success">Excellent</span>
                        <p class="small mt-2">Margin laba sangat baik. Pertahankan strategi saat ini.</p>
                    <?php elseif ($profitMargin['net_margin'] >= 10): ?>
                        <span class="badge bg-info">Baik</span>
                        <p class="small mt-2">Margin laba dalam kondisi baik. Ada ruang untuk optimisasi.</p>
                    <?php elseif ($profitMargin['net_margin'] >= 5): ?>
                        <span class="badge bg-warning">Cukup</span>
                        <p class="small mt-2">Margin laba cukup. Perlu strategi peningkatan efisiensi.</p>
                    <?php elseif ($profitMargin['net_margin'] >= 0): ?>
                        <span class="badge bg-secondary">Rendah</span>
                        <p class="small mt-2">Margin laba rendah. Evaluasi pricing dan biaya operasional.</p>
                    <?php else: ?>
                        <span class="badge bg-danger">Rugi</span>
                        <p class="small mt-2">Bisnis mengalami kerugian. Perlu tindakan segera.</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <h6 class="text-primary">Konsistensi Profit:</h6>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-<?= $profitMonths >= 8 ? 'success' : ($profitMonths >= 6 ? 'warning' : 'danger') ?>" 
                             style="width: <?= ($profitMonths/12)*100 ?>%"></div>
                    </div>
                    <small><?= $profitMonths ?> dari 12 bulan profit (<?= number_format(($profitMonths/12)*100, 0) ?>%)</small>
                </div>

                <div class="mb-3">
                    <h6 class="text-primary">Performa Terbaik:</h6>
                    <p class="small">
                        <strong><?= $maxProfitMonth ?>:</strong> 
                        <?= $maxProfit >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($maxProfit), 0, ',', '.') ?>
                    </p>
                </div>

                <?php if ($minProfit < 0): ?>
                <div class="mb-3">
                    <h6 class="text-danger">Perlu Perhatian:</h6>
                    <p class="small">
                        <strong><?= $minProfitMonth ?>:</strong> 
                        -Rp <?= number_format(abs($minProfit), 0, ',', '.') ?>
                    </p>
                </div>
                <?php endif; ?>

                <div class="mt-3">
                    <h6 class="text-primary">Rekomendasi:</h6>
                    <ul class="small">
                        <?php if ($profitMargin['net_margin'] < 10): ?>
                            <li>Evaluasi dan optimalkan biaya operasional</li>
                            <li>Review strategi pricing produk</li>
                        <?php endif; ?>
                        
                        <?php if ($profitMonths < 8): ?>
                            <li>Identifikasi pola musiman bisnis</li>
                            <li>Kembangkan strategi untuk bulan-bulan sulit</li>
                        <?php endif; ?>
                        
                        <?php if ($profitLossReport['total_sales'] > 0 && ($profitLossReport['cogs'] / $profitLossReport['total_sales']) > 0.7): ?>
                            <li>HPP terlalu tinggi, evaluasi supplier dan inventory</li>
                        <?php endif; ?>
                        
                        <li>Monitor trend bulanan secara berkala</li>
                        <li>Fokus pada produk dengan margin tertinggi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trend Laba Bersih Bulanan -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-custom">Trend Laba Bersih Bulanan (<?= $currentYear ?>)</h6>
                <div>
                    <button type="button" class="btn btn-info btn-sm" onclick="toggleView()">
                        <i class="fas fa-exchange-alt"></i> Toggle View
                    </button>
                    <button type="button" class="btn btn-success btn-sm" onclick="exportToCSV()">
                        <i class="fas fa-download"></i> Export CSV
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="tableView">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="profitTable">
                            <thead>
                                <tr>
                                    <th>Bulan</th>
                                    <th>Penjualan</th>
                                    <th>HPP</th>
                                    <th>Laba Kotor</th>
                                    <th>Laba Bersih</th>
                                    <th>Margin Bersih</th>
                                    <th>Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($monthlyNetProfitData)): ?>
                                    <?php 
                                    $prevNetProfit = null;
                                    foreach ($monthlyNetProfitData as $index => $data): 
                                        $netMargin = $data['sales'] > 0 ? ($data['net_profit'] / $data['sales']) * 100 : 0;
                                        $trend = '';
                                        if ($prevNetProfit !== null) {
                                            if ($data['net_profit'] > $prevNetProfit) {
                                                $trend = '<i class="fas fa-arrow-up text-success"></i>';
                                            } elseif ($data['net_profit'] < $prevNetProfit) {
                                                $trend = '<i class="fas fa-arrow-down text-danger"></i>';
                                            } else {
                                                $trend = '<i class="fas fa-minus text-secondary"></i>';
                                            }
                                        }
                                        $prevNetProfit = $data['net_profit'];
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
                                            <td><?= $trend ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Belum ada data untuk tahun <?= $currentYear ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div id="chartView" style="display: none;">
                    <canvas id="profitChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let currentView = 'table';
let chartInstance = null;

$(document).ready(function() {
    $('#profitTable').DataTable({
        "pageLength": 12,
        "ordering": false
    });
    
    initChart();
});

function toggleView() {
    if (currentView === 'table') {
        $('#tableView').hide();
        $('#chartView').show();
        currentView = 'chart';
        if (chartInstance) {
            chartInstance.update();
        }
    } else {
        $('#chartView').hide();
        $('#tableView').show();
        currentView = 'table';
    }
}

function initChart() {
    const ctx = document.getElementById('profitChart').getContext('2d');
    const monthlyData = <?= json_encode($monthlyNetProfitData) ?>;
    
    // Handle empty data
    if (!monthlyData || monthlyData.length === 0) {
        ctx.fillText('Tidak ada data untuk ditampilkan', 10, 50);
        return;
    }
    
    const labels = monthlyData.map(data => data.month);
    const netProfitData = monthlyData.map(data => data.net_profit);
    const salesData = monthlyData.map(data => data.sales);
    const grossProfitData = monthlyData.map(data => data.gross_profit);
    
    chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Laba Bersih',
                data: netProfitData,
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Penjualan',
                data: salesData,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.4,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Laba Bersih (Rp)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Penjualan (Rp)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    }
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Trend Laba Bersih vs Penjualan'
                }
            }
        }
    });
}

function exportToCSV() {
    var csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Bulan,Penjualan,HPP,Laba Kotor,Laba Bersih,Margin Bersih\n";
    
    <?php if (!empty($monthlyNetProfitData)): ?>
        <?php foreach ($monthlyNetProfitData as $data): ?>
            <?php $netMargin = $data['sales'] > 0 ? ($data['net_profit'] / $data['sales']) * 100 : 0; ?>
            csvContent += "<?= $data['month'] ?>,<?= $data['sales'] ?>,<?= $data['purchases'] ?>,<?= $data['gross_profit'] ?>,<?= $data['net_profit'] ?>,<?= number_format($netMargin, 1) ?>\n";
        <?php endforeach; ?>
    <?php else: ?>
        csvContent += "Tidak ada data,0,0,0,0,0\n";
    <?php endif; ?>
    
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "analisis_laba_bersih_<?= $currentYear ?>.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function printReport() {
    window.print();
}
</script>

<style>
@media print {
    .btn {
        display: none !important;
    }
    
    .card {
        break-inside: avoid;
        page-break-inside: avoid;
    }
    
    #chartView {
        display: none !important;
    }
    
    #tableView {
        display: block !important;
    }
}

.progress {
    height: 10px;
}

.badge {
    font-size: 0.8em;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}
</style>
