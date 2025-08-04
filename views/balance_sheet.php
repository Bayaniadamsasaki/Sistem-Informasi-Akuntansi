<?php
require_once 'controllers/ReportController.php';

$reportController = new ReportController();

// Default date (hari ini)
$reportDate = isset($_GET['report_date']) ? $_GET['report_date'] : date('Y-m-d');

// Ambil data neraca
$balanceSheet = $reportController->getBalanceSheet($reportDate);
$financialRatios = $reportController->getFinancialRatios($reportDate);

// Hitung persentase komposisi
$totalAset = $balanceSheet['aset']['total_aset'];
$kasPercentage = $totalAset > 0 ? ($balanceSheet['aset']['aset_lancar']['kas'] / $totalAset) * 100 : 0;
$piutangPercentage = $totalAset > 0 ? ($balanceSheet['aset']['aset_lancar']['piutang_usaha'] / $totalAset) * 100 : 0;
$persediaanPercentage = $totalAset > 0 ? ($balanceSheet['aset']['aset_lancar']['persediaan'] / $totalAset) * 100 : 0;
$asetTetapPercentage = $totalAset > 0 ? ($balanceSheet['aset']['aset_tetap'] / $totalAset) * 100 : 0;

$totalPasiva = $balanceSheet['kewajiban']['total_kewajiban'] + $balanceSheet['modal']['total_modal'];
$kewajibanPercentage = $totalPasiva > 0 ? ($balanceSheet['kewajiban']['total_kewajiban'] / $totalPasiva) * 100 : 0;
$modalPercentage = $totalPasiva > 0 ? ($balanceSheet['modal']['total_modal'] / $totalPasiva) * 100 : 0;
?>

<!-- Filter Tanggal -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-custom">
            <i class="fas fa-balance-scale me-2"></i>Neraca (Laporan Posisi Keuangan)
        </h6>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <input type="hidden" name="page" value="balance_sheet">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label for="report_date" class="form-label">Per Tanggal</label>
                    <input type="date" class="form-control" id="report_date" name="report_date" value="<?= $reportDate ?>">
                </div>
                <div class="col-md-8">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tampilkan Neraca
                    </button>
                    <button type="button" class="btn btn-success" onclick="printReport()">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                    <button type="button" class="btn btn-info" onclick="exportToCSV()">
                        <i class="fas fa-download"></i> Export CSV
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Status Keseimbangan -->
<?php if (!$balanceSheet['keseimbangan']['seimbang']): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Neraca tidak seimbang. Selisih: 
        <strong>Rp <?= number_format(abs($balanceSheet['keseimbangan']['selisih']), 0, ',', '.') ?></strong>
        <p class="mb-0 mt-2">
            <small>
                Total Aset: Rp <?= number_format($balanceSheet['aset']['total_aset'], 0, ',', '.') ?> | 
                Total Pasiva: Rp <?= number_format($balanceSheet['keseimbangan']['total_pasiva'], 0, ',', '.') ?>
            </small>
        </p>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php else: ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <strong>Excellent!</strong> Neraca dalam kondisi seimbang per <?= date('d/m/Y', strtotime($reportDate)) ?>.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Key Financial Indicators -->
<div class="row">
    <!-- Current Ratio -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-<?= $financialRatios['current_ratio'] >= 2 ? 'success' : ($financialRatios['current_ratio'] >= 1 ? 'warning' : 'danger') ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Current Ratio</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($financialRatios['current_ratio'], 2) ?>:1
                        </div>
                        <div class="text-xs text-gray-600">
                            <?php if ($financialRatios['current_ratio'] >= 2): ?>
                                Sangat Baik
                            <?php elseif ($financialRatios['current_ratio'] >= 1): ?>
                                Cukup Baik
                            <?php else: ?>
                                Perlu Perhatian
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Debt to Equity -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-<?= $financialRatios['debt_to_equity'] <= 0.5 ? 'success' : ($financialRatios['debt_to_equity'] <= 1 ? 'warning' : 'danger') ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Debt to Equity</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($financialRatios['debt_to_equity'], 2) ?>
                        </div>
                        <div class="text-xs text-gray-600">
                            <?php if ($financialRatios['debt_to_equity'] <= 0.5): ?>
                                Risiko Rendah
                            <?php elseif ($financialRatios['debt_to_equity'] <= 1): ?>
                                Risiko Sedang
                            <?php else: ?>
                                Risiko Tinggi
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROA -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">ROA</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($financialRatios['roa'], 1) ?>%
                        </div>
                        <div class="text-xs text-gray-600">Return on Assets</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROE -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">ROE</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= number_format($financialRatios['roe'], 1) ?>%
                        </div>
                        <div class="text-xs text-gray-600">Return on Equity</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-trophy fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Neraca Detail -->
<div class="row">
    <!-- ASET -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-wallet me-2"></i>ASET
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- Aset Lancar -->
                            <tr class="table-light">
                                <td><strong>ASET LANCAR</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($balanceSheet['aset']['aset_lancar']['total'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong><?= number_format(($balanceSheet['aset']['aset_lancar']['total'] / max($totalAset, 1)) * 100, 1) ?>%</strong></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Kas dan Setara Kas</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['kas'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($kasPercentage, 1) ?>%</td>
                            </tr>
                            <tr>
                                <td class="pl-4">Piutang Usaha</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['piutang_usaha'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($piutangPercentage, 1) ?>%</td>
                            </tr>
                            <tr>
                                <td class="pl-4">Persediaan Barang</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['persediaan'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($persediaanPercentage, 1) ?>%</td>
                            </tr>
                            
                            <!-- Aset Tetap -->
                            <tr class="table-light">
                                <td><strong>ASET TETAP</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($balanceSheet['aset']['aset_tetap'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong><?= number_format($asetTetapPercentage, 1) ?>%</strong></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Peralatan dan Etalase</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['aset']['aset_tetap'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($asetTetapPercentage, 1) ?>%</td>
                            </tr>
                            
                            <!-- Total Aset -->
                            <tr class="table-primary text-white">
                                <td><strong>TOTAL ASET</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($balanceSheet['aset']['total_aset'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong>100%</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- KEWAJIBAN & MODAL -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-danger text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-credit-card me-2"></i>KEWAJIBAN & MODAL
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- Kewajiban -->
                            <tr class="table-light">
                                <td><strong>KEWAJIBAN</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($balanceSheet['kewajiban']['total_kewajiban'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong><?= number_format($kewajibanPercentage, 1) ?>%</strong></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Hutang Usaha</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['kewajiban']['hutang_usaha'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format(($balanceSheet['kewajiban']['hutang_usaha'] / max($totalPasiva, 1)) * 100, 1) ?>%</td>
                            </tr>
                            <tr>
                                <td class="pl-4">Hutang Lainnya</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['kewajiban']['hutang_lainnya'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format(($balanceSheet['kewajiban']['hutang_lainnya'] / max($totalPasiva, 1)) * 100, 1) ?>%</td>
                            </tr>
                            
                            <!-- Modal -->
                            <tr class="table-light">
                                <td><strong>MODAL</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($balanceSheet['modal']['total_modal'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong><?= number_format($modalPercentage, 1) ?>%</strong></td>
                            </tr>
                            <tr>
                                <td class="pl-4">Modal Awal</td>
                                <td class="text-right">Rp <?= number_format($balanceSheet['modal']['modal_awal'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format(($balanceSheet['modal']['modal_awal'] / max($totalPasiva, 1)) * 100, 1) ?>%</td>
                            </tr>
                            <tr>
                                <td class="pl-4">Laba Ditahan</td>
                                <td class="text-right <?= $balanceSheet['modal']['laba_ditahan'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $balanceSheet['modal']['laba_ditahan'] >= 0 ? 'Rp ' : '-Rp ' ?><?= number_format(abs($balanceSheet['modal']['laba_ditahan']), 0, ',', '.') ?>
                                </td>
                                <td class="text-right"><?= number_format(($balanceSheet['modal']['laba_ditahan'] / max($totalPasiva, 1)) * 100, 1) ?>%</td>
                            </tr>
                            
                            <!-- Total Pasiva -->
                            <tr class="table-danger text-white">
                                <td><strong>TOTAL KEWAJIBAN & MODAL</strong></td>
                                <td class="text-right"><strong>Rp <?= number_format($balanceSheet['keseimbangan']['total_pasiva'], 0, ',', '.') ?></strong></td>
                                <td class="text-right"><strong>100%</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Analisis dan Chart -->
<div class="row">
    <!-- Komposisi Aset -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Komposisi Aset</h6>
            </div>
            <div class="card-body">
                <canvas id="assetChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Struktur Modal -->
    <div class="col-md-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Struktur Modal</h6>
            </div>
            <div class="card-body">
                <canvas id="equityChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Financial Health Analysis -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Analisis Kesehatan Keuangan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h6 class="text-primary">📊 Analisis Posisi Keuangan Toko Supri:</h6>
                        
                        <!-- Analisis Kas dan Likuiditas -->
                        <div class="mb-3 p-3 border-left border-info bg-light rounded">
                            <h6 class="text-info mb-2">
                                <i class="fas fa-money-bill-wave me-2"></i>Kondisi Kas & Likuiditas
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Current Ratio:</small>
                                    <div class="fw-bold <?= $financialRatios['current_ratio'] >= 1.5 ? 'text-success' : ($financialRatios['current_ratio'] >= 1 ? 'text-warning' : 'text-danger') ?>">
                                        <?= number_format($financialRatios['current_ratio'], 2) ?>:1
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Persentase Kas:</small>
                                    <div class="fw-bold <?= $kasPercentage >= 10 ? 'text-success' : ($kasPercentage >= 5 ? 'text-warning' : 'text-danger') ?>">
                                        <?= number_format($kasPercentage, 1) ?>%
                                    </div>
                                </div>
                            </div>
                            <p class="mb-0 mt-2">
                                <?php if ($financialRatios['current_ratio'] >= 2): ?>
                                    <span class="text-success">✅ Excellent!</span> Toko memiliki likuiditas sangat baik. Kas mencukupi untuk operasional dan pembayaran hutang.
                                <?php elseif ($financialRatios['current_ratio'] >= 1.2): ?>
                                    <span class="text-info">✅ Baik</span> Likuiditas sehat, namun perlu dijaga agar tidak turun di bawah 1.2
                                <?php elseif ($financialRatios['current_ratio'] >= 1): ?>
                                    <span class="text-warning">⚠️ Hati-hati</span> Likuiditas minimal. Segera tingkatkan kas atau kurangi hutang jangka pendek.
                                <?php else: ?>
                                    <span class="text-danger">🚨 Kritis</span> Toko berisiko tidak dapat membayar hutang! Segera ambil tindakan darurat.
                                <?php endif; ?>
                            </p>
                        </div>

                        <!-- Analisis Piutang -->
                        <div class="mb-3 p-3 border-left border-warning bg-light rounded">
                            <h6 class="text-warning mb-2">
                                <i class="fas fa-handshake me-2"></i>Manajemen Piutang
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Persentase Piutang:</small>
                                    <div class="fw-bold <?= $piutangPercentage <= 25 ? 'text-success' : ($piutangPercentage <= 40 ? 'text-warning' : 'text-danger') ?>">
                                        <?= number_format($piutangPercentage, 1) ?>%
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Nilai Piutang:</small>
                                    <div class="fw-bold">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['piutang_usaha'], 0, ',', '.') ?></div>
                                </div>
                            </div>
                            <p class="mb-0 mt-2">
                                <?php if ($piutangPercentage <= 20): ?>
                                    <span class="text-success">✅ Optimal</span> Piutang terkendali dengan baik. Sistem kredit berjalan sehat.
                                <?php elseif ($piutangPercentage <= 35): ?>
                                    <span class="text-warning">⚠️ Perhatian</span> Piutang cukup besar. Tingkatkan penagihan dan evaluasi kebijakan kredit.
                                <?php else: ?>
                                    <span class="text-danger">🚨 Berlebihan</span> Piutang terlalu tinggi! Segera perketat penagihan dan batasi kredit baru.
                                <?php endif; ?>
                            </p>
                        </div>

                        <!-- Analisis Persediaan -->
                        <div class="mb-3 p-3 border-left border-success bg-light rounded">
                            <h6 class="text-success mb-2">
                                <i class="fas fa-boxes me-2"></i>Manajemen Stok
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Persentase Persediaan:</small>
                                    <div class="fw-bold <?= $persediaanPercentage <= 40 ? 'text-success' : ($persediaanPercentage <= 60 ? 'text-warning' : 'text-danger') ?>">
                                        <?= number_format($persediaanPercentage, 1) ?>%
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Nilai Stok:</small>
                                    <div class="fw-bold">Rp <?= number_format($balanceSheet['aset']['aset_lancar']['persediaan'], 0, ',', '.') ?></div>
                                </div>
                            </div>
                            <p class="mb-0 mt-2">
                                <?php if ($persediaanPercentage <= 35): ?>
                                    <span class="text-success">✅ Efisien</span> Inventory management baik. Stok tidak menumpuk dan perputaran lancar.
                                <?php elseif ($persediaanPercentage <= 50): ?>
                                    <span class="text-warning">⚠️ Evaluasi</span> Stok cukup besar. Periksa barang slow-moving dan tingkatkan turnover.
                                <?php else: ?>
                                    <span class="text-danger">🚨 Berlebihan</span> Stok menumpuk! Lakukan clearance sale dan kurangi pembelian.
                                <?php endif; ?>
                            </p>
                        </div>

                        <!-- Analisis Struktur Modal -->
                        <div class="mb-3 p-3 border-left border-primary bg-light rounded">
                            <h6 class="text-primary mb-2">
                                <i class="fas fa-chart-pie me-2"></i>Struktur Permodalan
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Debt to Equity:</small>
                                    <div class="fw-bold <?= $financialRatios['debt_to_equity'] <= 0.5 ? 'text-success' : ($financialRatios['debt_to_equity'] <= 1 ? 'text-warning' : 'text-danger') ?>">
                                        <?= number_format($financialRatios['debt_to_equity'], 2) ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Modal vs Hutang:</small>
                                    <div class="fw-bold"><?= number_format($modalPercentage, 1) ?>% : <?= number_format($kewajibanPercentage, 1) ?>%</div>
                                </div>
                            </div>
                            <p class="mb-0 mt-2">
                                <?php if ($financialRatios['debt_to_equity'] <= 0.4): ?>
                                    <span class="text-success">✅ Konservatif</span> Modal kuat, hutang rendah. Posisi financial sangat aman untuk ekspansi.
                                <?php elseif ($financialRatios['debt_to_equity'] <= 0.8): ?>
                                    <span class="text-info">✅ Seimbang</span> Struktur modal sehat dengan leverage yang wajar.
                                <?php elseif ($financialRatios['debt_to_equity'] <= 1.2): ?>
                                    <span class="text-warning">⚠️ Moderat</span> Hutang mulai besar. Hati-hati dengan tambahan hutang baru.
                                <?php else: ?>
                                    <span class="text-danger">🚨 Berisiko</span> Hutang terlalu besar! Fokus pada pelunasan dan hindari hutang baru.
                                <?php endif; ?>
                            </p>
                        </div>

                        <h6 class="text-primary mt-4">🎯 Rekomendasi Strategis:</h6>
                        <div class="alert alert-info">
                            <ul class="mb-0">
                                <?php if ($financialRatios['current_ratio'] < 1.2): ?>
                                    <li><strong>Prioritas Tinggi:</strong> Tingkatkan kas dengan promosi penjualan tunai dan percepat penagihan piutang</li>
                                <?php endif; ?>
                                
                                <?php if ($piutangPercentage > 30): ?>
                                    <li><strong>Manajemen Piutang:</strong> Buat sistem reminder rutin dan berikan insentif pembayaran lebih cepat</li>
                                <?php endif; ?>
                                
                                <?php if ($persediaanPercentage > 45): ?>
                                    <li><strong>Optimasi Stok:</strong> Analisa barang slow-moving, buat program bundling, kurangi pembelian sementara</li>
                                <?php endif; ?>
                                
                                <?php if ($financialRatios['debt_to_equity'] > 1): ?>
                                    <li><strong>Perbaikan Modal:</strong> Prioritaskan pelunasan hutang dan pertimbangkan penambahan modal</li>
                                <?php endif; ?>
                                
                                <?php if ($kasPercentage < 10): ?>
                                    <li><strong>Emergency Fund:</strong> Siapkan dana darurat minimal 10% dari total aset untuk stabilitas</li>
                                <?php endif; ?>
                                
                                <li><strong>Monitoring Rutin:</strong> Periksa neraca setiap minggu untuk deteksi dini masalah keuangan</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="text-center">
                            <h6 class="text-primary">💪 Skor Kesehatan Toko</h6>
                            <?php 
                                $healthScore = 0;
                                $scoreDetails = [];
                                
                                // Likuiditas (30 poin)
                                if ($financialRatios['current_ratio'] >= 2) {
                                    $healthScore += 30;
                                    $scoreDetails[] = "Likuiditas Excellent (+30)";
                                } elseif ($financialRatios['current_ratio'] >= 1.2) {
                                    $healthScore += 20;
                                    $scoreDetails[] = "Likuiditas Baik (+20)";
                                } elseif ($financialRatios['current_ratio'] >= 1) {
                                    $healthScore += 10;
                                    $scoreDetails[] = "Likuiditas Minimal (+10)";
                                } else {
                                    $scoreDetails[] = "Likuiditas Bermasalah (+0)";
                                }
                                
                                // Struktur Modal (25 poin)
                                if ($financialRatios['debt_to_equity'] <= 0.4) {
                                    $healthScore += 25;
                                    $scoreDetails[] = "Modal Sangat Kuat (+25)";
                                } elseif ($financialRatios['debt_to_equity'] <= 0.8) {
                                    $healthScore += 20;
                                    $scoreDetails[] = "Modal Sehat (+20)";
                                } elseif ($financialRatios['debt_to_equity'] <= 1.2) {
                                    $healthScore += 10;
                                    $scoreDetails[] = "Modal Cukup (+10)";
                                } else {
                                    $scoreDetails[] = "Modal Berisiko (+0)";
                                }
                                
                                // Manajemen Piutang (20 poin)
                                if ($piutangPercentage <= 20) {
                                    $healthScore += 20;
                                    $scoreDetails[] = "Piutang Optimal (+20)";
                                } elseif ($piutangPercentage <= 35) {
                                    $healthScore += 15;
                                    $scoreDetails[] = "Piutang Wajar (+15)";
                                } elseif ($piutangPercentage <= 50) {
                                    $healthScore += 5;
                                    $scoreDetails[] = "Piutang Tinggi (+5)";
                                } else {
                                    $scoreDetails[] = "Piutang Berlebihan (+0)";
                                }
                                
                                // Manajemen Stok (15 poin)
                                if ($persediaanPercentage <= 35) {
                                    $healthScore += 15;
                                    $scoreDetails[] = "Stok Efisien (+15)";
                                } elseif ($persediaanPercentage <= 50) {
                                    $healthScore += 10;
                                    $scoreDetails[] = "Stok Wajar (+10)";
                                } elseif ($persediaanPercentage <= 65) {
                                    $healthScore += 5;
                                    $scoreDetails[] = "Stok Tinggi (+5)";
                                } else {
                                    $scoreDetails[] = "Stok Berlebihan (+0)";
                                }
                                
                                // Keseimbangan Neraca (10 poin)
                                if ($balanceSheet['keseimbangan']['seimbang']) {
                                    $healthScore += 10;
                                    $scoreDetails[] = "Neraca Seimbang (+10)";
                                } else {
                                    $scoreDetails[] = "Neraca Tidak Seimbang (+0)";
                                }
                            ?>
                            
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-<?= $healthScore >= 80 ? 'success' : ($healthScore >= 60 ? 'info' : ($healthScore >= 40 ? 'warning' : 'danger')) ?> progress-bar-animated" 
                                     style="width: <?= $healthScore ?>%">
                                    <strong><?= $healthScore ?>/100</strong>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <?php if ($healthScore >= 80): ?>
                                    <h5 class="text-success mb-2">
                                        <i class="fas fa-trophy"></i> EXCELLENT
                                    </h5>
                                    <p class="text-success small">Toko dalam kondisi sangat sehat! Siap untuk ekspansi.</p>
                                <?php elseif ($healthScore >= 60): ?>
                                    <h5 class="text-info mb-2">
                                        <i class="fas fa-thumbs-up"></i> SEHAT
                                    </h5>
                                    <p class="text-info small">Kondisi baik dengan beberapa area yang bisa diperbaiki.</p>
                                <?php elseif ($healthScore >= 40): ?>
                                    <h5 class="text-warning mb-2">
                                        <i class="fas fa-exclamation-triangle"></i> HATI-HATI
                                    </h5>
                                    <p class="text-warning small">Perlu perhatian dan perbaikan pada beberapa aspek.</p>
                                <?php else: ?>
                                    <h5 class="text-danger mb-2">
                                        <i class="fas fa-exclamation-circle"></i> PERLU PERBAIKAN
                                    </h5>
                                    <p class="text-danger small">Segera ambil tindakan perbaikan!</p>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Detail Skor -->
                            <div class="text-start">
                                <h6 class="text-muted small mb-2">Breakdown Skor:</h6>
                                <?php foreach ($scoreDetails as $detail): ?>
                                    <div class="small text-muted mb-1">• <?= $detail ?></div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="mt-3 p-2 bg-light rounded">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Evaluasi ulang setiap minggu untuk monitoring kesehatan keuangan toko.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    initAssetChart();
    initEquityChart();
});

function initAssetChart() {
    const ctx = document.getElementById('assetChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Kas', 'Piutang', 'Persediaan', 'Aset Tetap'],
            datasets: [{
                data: [
                    <?= $balanceSheet['aset']['aset_lancar']['kas'] ?>,
                    <?= $balanceSheet['aset']['aset_lancar']['piutang_usaha'] ?>,
                    <?= $balanceSheet['aset']['aset_lancar']['persediaan'] ?>,
                    <?= $balanceSheet['aset']['aset_tetap'] ?>
                ],
                backgroundColor: [
                    '#36A2EB',
                    '#FFCE56',
                    '#FF6384',
                    '#4BC0C0'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return context.label + ': Rp ' + value.toLocaleString('id-ID') + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
}

function initEquityChart() {
    const ctx = document.getElementById('equityChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hutang', 'Modal Awal', 'Laba Ditahan'],
            datasets: [{
                data: [
                    <?= $balanceSheet['kewajiban']['total_kewajiban'] ?>,
                    <?= $balanceSheet['modal']['modal_awal'] ?>,
                    <?= max(0, $balanceSheet['modal']['laba_ditahan']) ?>
                ],
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#4BC0C0'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return context.label + ': Rp ' + value.toLocaleString('id-ID') + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
}

function exportToCSV() {
    var csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "NERACA PER <?= strtoupper(date('d/m/Y', strtotime($reportDate))) ?>\n\n";
    csvContent += "ASET,,\n";
    csvContent += "Aset Lancar,,\n";
    csvContent += "Kas dan Setara Kas,<?= $balanceSheet['aset']['aset_lancar']['kas'] ?>,\n";
    csvContent += "Piutang Usaha,<?= $balanceSheet['aset']['aset_lancar']['piutang_usaha'] ?>,\n";
    csvContent += "Persediaan,<?= $balanceSheet['aset']['aset_lancar']['persediaan'] ?>,\n";
    csvContent += "Total Aset Lancar,<?= $balanceSheet['aset']['aset_lancar']['total'] ?>,\n";
    csvContent += "Aset Tetap,<?= $balanceSheet['aset']['aset_tetap'] ?>,\n";
    csvContent += "TOTAL ASET,<?= $balanceSheet['aset']['total_aset'] ?>,\n\n";
    csvContent += "KEWAJIBAN & MODAL,,\n";
    csvContent += "Hutang Usaha,<?= $balanceSheet['kewajiban']['hutang_usaha'] ?>,\n";
    csvContent += "Hutang Lainnya,<?= $balanceSheet['kewajiban']['hutang_lainnya'] ?>,\n";
    csvContent += "Total Kewajiban,<?= $balanceSheet['kewajiban']['total_kewajiban'] ?>,\n";
    csvContent += "Modal Awal,<?= $balanceSheet['modal']['modal_awal'] ?>,\n";
    csvContent += "Laba Ditahan,<?= $balanceSheet['modal']['laba_ditahan'] ?>,\n";
    csvContent += "Total Modal,<?= $balanceSheet['modal']['total_modal'] ?>,\n";
    csvContent += "TOTAL KEWAJIBAN & MODAL,<?= $balanceSheet['keseimbangan']['total_pasiva'] ?>,\n";
    
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "neraca_<?= str_replace('-', '', $reportDate) ?>.csv");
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
    .btn, .alert {
        display: none !important;
    }
    
    .card {
        break-inside: avoid;
        page-break-inside: avoid;
        border: 1px solid #000 !important;
    }
    
    .card-header {
        background-color: #f8f9fa !important;
        color: #000 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .table {
        font-size: 12px;
    }
    
    .bg-primary, .bg-danger {
        background-color: #f8f9fa !important;
        color: #000 !important;
    }
}

.progress {
    height: 10px;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.card-header.bg-primary {
    background-color: #007bff !important;
}

.card-header.bg-danger {
    background-color: #dc3545 !important;
}

/* Enhanced Analysis Styles */
.border-left {
    border-left: 4px solid;
}

.border-left.border-info {
    border-left-color: #17a2b8;
}

.border-left.border-warning {
    border-left-color: #ffc107;
}

.border-left.border-success {
    border-left-color: #28a745;
}

.border-left.border-primary {
    border-left-color: #007bff;
}

.progress-bar-animated {
    animation: progress-bar-stripes 1s linear infinite;
}

@keyframes progress-bar-stripes {
    0% {
        background-position: 1rem 0;
    }
    100% {
        background-position: 0 0;
    }
}

.bg-light {
    background-color: #f8f9fa !important;
}

.small {
    font-size: 0.875em;
}

.fw-bold {
    font-weight: 700 !important;
}

/* Custom alert styling */
.alert-info {
    border-left: 4px solid #17a2b8;
}

/* Hover effects for analysis cards */
.border-left:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
