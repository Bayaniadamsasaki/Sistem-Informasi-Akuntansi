<?php
require_once 'controllers/ProductController.php';
require_once 'controllers/SalesController.php';
require_once 'models/Sale.php';

$productController = new ProductController();
$salesController = new SalesController();

$products = $productController->getAllProducts();
$sales = $salesController->getAllSales();


$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_sale') {
        $saleData = [
            'customer_name' => $_POST['customer_name'],
            'payment_method' => $_POST['payment_method'],
            'status' => $_POST['status'],
            'items' => []
        ];
        
        
        $productIds = $_POST['product_id'];
        $quantities = $_POST['quantity'];
        
        for ($i = 0; $i < count($productIds); $i++) {
            if (!empty($productIds[$i]) && !empty($quantities[$i])) {
                $saleData['items'][] = [
                    'product_id' => $productIds[$i],
                    'quantity' => $quantities[$i]
                ];
            }
        }
        
        $result = $salesController->createSale($saleData);
        
        if ($result['success']) {
            $message = $result['message'];
            $messageType = 'success';
            
            $sales = $salesController->getAllSales();
        } else {
            $message = $result['message'];
            $messageType = 'danger';
        }
    }
}


if (isset($_GET['action']) && $_GET['action'] == 'print' && isset($_GET['id'])) {
    $saleId = $_GET['id'];
    $receipt = $salesController->generateReceipt($saleId);
    
    if ($receipt['success']) {
        
        $receiptData = $receipt['data'];
    }
}


if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
    $saleId = $_GET['id'];
    $saleDetail = $salesController->getSaleById($saleId);
}
?>

<!-- Alert Message -->
<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Tombol Tambah Penjualan -->
<div class="mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSaleModal">
        <i class="fas fa-plus"></i> Tambah Penjualan
    </button>
</div>

<!-- Tabel Penjualan -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-custom">Daftar Penjualan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?= $sale['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($sale['date'])) ?></td>
                            <td><?= $sale['customer_name'] ?></td>
                            <td>Rp <?= number_format($sale['total'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($sale['payment_method'] == 'cash'): ?>
                                    <span class="badge bg-success">Tunai</span>
                                <?php elseif ($sale['payment_method'] == 'credit'): ?>
                                    <span class="badge bg-warning">Kredit</span>
                                <?php else: ?>
                                    <span class="badge bg-info"><?= $sale['payment_method'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($sale['status'] == 'completed'): ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php elseif ($sale['status'] == 'pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= $sale['status'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?page=sales&action=view&id=<?= $sale['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Penjualan -->
<div class="modal fade" id="addSaleModal" tabindex="-1" aria-labelledby="addSaleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSaleModalLabel">Tambah Penjualan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_sale">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="payment_method" class="form-label">Metode Pembayaran</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="cash">Tunai</option>
                                <option value="credit">Kredit</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    
                    <hr>
                    
                    <h6>Item Penjualan</h6>
                    <div id="sale_items">
                        <div class="row mb-3 sale-item">
                            <div class="col-md-4">
                                <label class="form-label">Produk</label>
                                <select class="form-select product-select" name="product_id[]" required>
                                    <option value="">-- Cari produk berdasarkan nama, kode, atau kategori --</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product['id'] ?>" 
                                                data-price="<?= $product['price'] ?>" 
                                                data-stock="<?= $product['stock'] ?>" 
                                                data-unit="<?= $product['unit'] ?? 'pcs' ?>"
                                                data-code="<?= $product['code'] ?? '' ?>"
                                                data-category="<?= $product['category'] ?? '' ?>">
                                            <?= htmlspecialchars($product['name']) ?> - 
                                            Kode: <?= htmlspecialchars($product['code'] ?? 'N/A') ?> - 
                                            Harga: Rp <?= number_format($product['price'], 0, ',', '.') ?> - 
                                            Stok: <?= $product['stock'] ?> <?= htmlspecialchars($product['unit'] ?? 'pcs') ?>
                                            <?php if (!empty($product['category'])): ?> - 
                                            Kategori: <?= htmlspecialchars($product['category']) ?>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Harga Jual</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control price-input" name="price[]" min="0" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Jumlah <span class="unit-label"></span></label>
                                <input type="number" class="form-control quantity-input" name="quantity[]" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Subtotal</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control subtotal" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-success" id="add_item">
                            <i class="fas fa-plus"></i> Tambah Item
                        </button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="mb-3">
                                <label class="form-label">Total Penjualan</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control" id="total_amount" name="total_amount" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cetak Struk -->
<?php if (isset($receiptData)): ?>
<style>
/* Style untuk preview struk di modal */
#receipt {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 500px;
    margin: 0 auto;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.receipt-card {
    padding: 2rem;
    background: white;
    border-radius: 8px;
}

.receipt-container {
    padding: 0 1rem;
}

.receipt-thank-you {
    font-size: 1.8rem;
    font-weight: 600;
    margin: 2rem 0;
    text-align: center;
    color: #333;
}

.receipt-customer-info {
    list-style: none;
    padding: 0;
    margin-bottom: 1rem;
}

.receipt-customer-info li {
    margin-bottom: 0.5rem;
}

.receipt-customer-info .text-black {
    color: #000 !important;
    font-weight: 500;
}

.receipt-customer-info .text-muted {
    color: #6c757d !important;
}

.receipt-divider {
    border: none;
    border-top: 1px solid #dee2e6;
    margin: 1rem 0;
}

.receipt-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    padding: 0.5rem 0;
}

.receipt-item-name {
    flex: 1;
    font-weight: 500;
}

.receipt-item-price {
    font-weight: 600;
    color: #333;
}

.receipt-divider-thick {
    border: none;
    border-top: 2px solid #000;
    margin: 1rem 0;
}

.receipt-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 1rem 0;
}

.receipt-total-amount {
    font-weight: bold;
    font-size: 1.2rem;
    color: #000;
}

.receipt-footer {
    text-align: center;
    margin-top: 3rem;
    color: #6c757d;
}

.receipt-footer a {
    color: #17a2b8;
    text-decoration: underline;
}

.receipt-footer p {
    margin-top: 0.5rem;
    font-size: 0.9rem;
}

/* Style untuk cetak - FORCE UPDATE WITH INLINE STYLES */
@media print {
    @page { 
        margin: 0.3in; 
        size: A4; 
    }
    
    * {
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    html, body {
        background: white !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        color: #333 !important;
        margin: 0 !important;
        padding: 0 !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
    }
    
    body * { 
        visibility: hidden !important; 
    }
    
    #receipt, #receipt * { 
        visibility: visible !important; 
    }
    
    #receipt {
        position: absolute !important;
        left: 50% !important;
        top: 20px !important;
        transform: translateX(-50%) !important;
        width: 600px !important;
        max-width: 600px !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        border: 2px solid #ddd !important;
        border-radius: 12px !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        overflow: visible !important;
    }
    
    .modal, .modal-dialog, .modal-content, .modal-header, .modal-footer, .btn {
        display: none !important;
    }
    
    .receipt-card {
        padding: 3rem 2.5rem !important;
        background: white !important;
        border-radius: 12px !important;
        margin: 0 !important;
        box-shadow: none !important;
    }
    
    .receipt-container {
        padding: 0 1rem !important;
        max-width: 100% !important;
    }
    
    .receipt-thank-you {
        font-size: 2.5rem !important;
        font-weight: 700 !important;
        margin: 2.5rem 0 !important;
        text-align: center !important;
        color: #2c3e50 !important;
        page-break-after: avoid !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        letter-spacing: 0.5px !important;
    }
    
    .row {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        display: block !important;
    }
    
    .receipt-customer-info {
        list-style: none !important;
        padding: 0 !important;
        margin-bottom: 2.5rem !important;
        width: 100% !important;
        background: #f8f9fa !important;
        border-radius: 8px !important;
        padding: 1.5rem !important;
    }
    
    .receipt-customer-info li {
        margin-bottom: 0.8rem !important;
        font-size: 1.2rem !important;
        line-height: 1.6 !important;
        color: #333 !important;
    }
    
    .receipt-customer-info .text-black {
        color: #000 !important;
        font-weight: 600 !important;
        font-size: 1.3rem !important;
    }
    
    .receipt-customer-info .text-muted {
        color: #495057 !important;
        font-size: 1.1rem !important;
    }
    
    .mt-1 {
        margin-top: 0.5rem !important;
    }
    
    .receipt-divider {
        border: none !important;
        border-top: 1px solid #dee2e6 !important;
        margin: 1.5rem 0 !important;
        width: 100% !important;
        page-break-inside: avoid !important;
    }
    
    .receipt-item-row {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-bottom: 1rem !important;
        padding: 1rem 0 !important;
        font-size: 1.2rem !important;
        width: 100% !important;
        page-break-inside: avoid !important;
        border-bottom: 1px solid #eee !important;
        background: #fafafa !important;
        border-radius: 6px !important;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    
    .receipt-item-name {
        flex: 1 !important;
        font-weight: 500 !important;
        color: #333 !important;
        text-align: left !important;
        margin-right: 1rem !important;
    }
    
    .receipt-item-price {
        font-weight: 700 !important;
        color: #007bff !important;
        text-align: right !important;
        white-space: nowrap !important;
        min-width: 150px !important;
        font-size: 1.2rem !important;
    }
    
    .receipt-divider-thick {
        border: none !important;
        border-top: 3px solid #000 !important;
        margin: 2.5rem 0 !important;
        width: 100% !important;
        page-break-inside: avoid !important;
    }
    
    .receipt-total-row {
        display: block !important;
        width: 100% !important;
        margin: 2.5rem 0 !important;
        page-break-inside: avoid !important;
        background: #e9ecef !important;
        border-radius: 8px !important;
        padding: 1.5rem !important;
    }
    
    .receipt-total-row .col-xl-12 {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .receipt-total-amount {
        font-weight: bold !important;
        font-size: 1.8rem !important;
        color: #dc3545 !important;
        text-align: right !important;
        width: 100% !important;
        display: block !important;
        margin: 1rem 0 !important;
        letter-spacing: 1px !important;
    }
    
    .text-black {
        color: #000 !important;
    }
    
    .receipt-footer {
        text-align: center !important;
        margin-top: 4rem !important;
        color: #6c757d !important;
        page-break-inside: avoid !important;
        padding: 2rem 1rem !important;
        background: #f8f9fa !important;
        border-radius: 8px !important;
        border-top: 2px solid #dee2e6 !important;
    }
    
    .receipt-footer a {
        color: #007bff !important;
        text-decoration: underline !important;
        font-size: 1.1rem !important;
        font-weight: 600 !important;
    }
    
    .receipt-footer p {
        margin-top: 1rem !important;
        font-size: 1rem !important;
        line-height: 1.6 !important;
        color: #495057 !important;
    }
    
    .text-info {
        color: #007bff !important;
    }
}
</style>

<div class="modal fade" id="printReceiptModal" tabindex="-1" aria-labelledby="printReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printReceiptModalLabel">
                    <i class="fas fa-receipt me-2"></i>Receipt Penjualan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="receipt" style="max-width: 400px; margin: 0 auto; padding: 2rem; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: white; border: 2px solid #e9ecef; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); color: #000;">
                    <!-- Header Toko -->
                    <div class="receipt-header" style="text-align: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #007bff;">
                        <h2 style="font-size: 24px; font-weight: 700; color: #007bff; margin-bottom: 0.5rem;">Toko Sembako Supri</h2>
                        <div style="font-size: 14px; color: #6c757d;">Jalan Tanjung Baru, RT3/RW1</div>
                        <div style="font-size: 14px; color: #6c757d;">Desa Tambusai Barat</div>
                        <div style="font-size: 14px; color: #6c757d; margin-top: 0.5rem; font-weight: 600;">STRUK PENJUALAN</div>
                    </div>
                    
                    <!-- Info Transaksi -->
                    <div class="receipt-info" style="margin-bottom: 1.5rem; background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #007bff;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>Pelanggan:</strong></span>
                            <span style="color: #000;"><?= $receiptData['sale']['customer_name'] ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>No Invoice:</strong></span>
                            <span style="color: #000;">#<?= $receiptData['sale']['id'] ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>Tanggal:</strong></span>
                            <span style="color: #000;">
                                <?php 
                                // Parse tanggal dari format d/m/Y H:i ke format yang diinginkan
                                $dateStr = $receiptData['date'];
                                if (strpos($dateStr, '/') !== false) {
                                    // Jika format d/m/Y H:i, parse ulang
                                    $dateParts = explode(' ', $dateStr);
                                    $datePart = $dateParts[0]; // dd/mm/yyyy
                                    $timePart = isset($dateParts[1]) ? $dateParts[1] : '00:00';
                                    
                                    $dateComponents = explode('/', $datePart);
                                    if (count($dateComponents) === 3) {
                                        $day = $dateComponents[0];
                                        $month = $dateComponents[1];
                                        $year = $dateComponents[2];
                                        $formattedDate = date('F j, Y', mktime(0, 0, 0, $month, $day, $year));
                                        echo $formattedDate . ' ' . $timePart;
                                    } else {
                                        echo date('F j, Y H:i');
                                    }
                                } else {
                                    // Jika format lain, gunakan strtotime
                                    $timestamp = strtotime($dateStr);
                                    echo $timestamp ? date('F j, Y H:i', $timestamp) : date('F j, Y H:i');
                                }
                                ?>
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>Metode Bayar:</strong></span>
                            <span style="color: #000;"><?= ucfirst($receiptData['sale']['payment_method']) ?></span>
                        </div>
                    </div>
                    
                    <!-- Items -->
                    <div style="margin-bottom: 1.5rem;">
                        <h6 style="color: #007bff; font-weight: 600; margin-bottom: 1rem; font-size: 16px;">Daftar Belanja</h6>
                        <?php foreach ($receiptData['details'] as $item): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; padding: 0.75rem; background: #f8f9fa; border-radius: 6px; border-left: 3px solid #007bff;">
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #333; margin-bottom: 0.25rem;"><?= $item['product_name'] ?></div>
                                <div style="font-size: 13px; color: #6c757d;"><?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                            </div>
                            <div style="font-weight: 600; color: #007bff; font-size: 15px;">
                                Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Total -->
                    <div style="background: #e3f2fd; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 2px solid #007bff;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 18px; font-weight: 700; color: #007bff;">TOTAL BELANJA:</span>
                            <span style="font-size: 20px; font-weight: 700; color: #007bff;">Rp <?= number_format($receiptData['sale']['total'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #dee2e6;">
                        <p style="margin: 0.5rem 0; font-size: 14px; color: #007bff; font-weight: 600;">Terima kasih atas kunjungan Anda!</p>
                        <p style="margin: 0.5rem 0; font-size: 12px; color: #6c757d;">Barang yang sudah dibeli tidak dapat dikembalikan</p>
                        <p style="margin: 0.5rem 0; font-size: 12px; color: #6c757d;">~ Toko Sembako Supri ~</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
                <button type="button" class="btn btn-primary" onclick="printReceipt()">
                    <i class="fas fa-print me-1"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Detail Penjualan -->
<?php if (isset($saleDetail)): ?>
<div class="modal fade" id="viewSaleModal" tabindex="-1" aria-labelledby="viewSaleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewSaleModalLabel">Detail Penjualan #<?= $saleDetail['id'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($saleDetail['date'])) ?></p>
                        <p><strong>Pelanggan:</strong> <?= $saleDetail['customer_name'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <?php if ($saleDetail['status'] == 'completed'): ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php elseif ($saleDetail['status'] == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= $saleDetail['status'] ?></span>
                            <?php endif; ?>
                        </p>
                        <p><strong>Metode Pembayaran:</strong> 
                            <?php if ($saleDetail['payment_method'] == 'cash'): ?>
                                <span class="badge bg-success">Tunai</span>
                            <?php elseif ($saleDetail['payment_method'] == 'credit'): ?>
                                <span class="badge bg-warning">Kredit</span>
                            <?php else: ?>
                                <span class="badge bg-info"><?= $saleDetail['payment_method'] ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                
                <h6>Item Penjualan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saleDetail['details'] as $item): ?>
                                <tr>
                                    <td><?= $item['product_name'] ?></td>
                                    <td class="text-end">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <td class="text-end"><?= $item['quantity'] ?></td>
                                    <td class="text-end">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">Rp <?= number_format($saleDetail['total'], 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="index.php?page=sales&action=print&id=<?= $saleDetail['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function updateSubtotal(element) {
    const row = element.closest('.sale-item');
    const select = row.querySelector('.product-select');
    const quantity = row.querySelector('.quantity-input');
    const subtotal = row.querySelector('.subtotal');
    const unitLabel = row.querySelector('.unit-label');
    
    if (select.value) {
        const price = select.options[select.selectedIndex].dataset.price;
        const stock = parseInt(select.options[select.selectedIndex].dataset.stock);
        const unit = select.options[select.selectedIndex].dataset.unit || 'pcs';
        
        // Update unit label
        unitLabel.textContent = `(${unit})`;
        
        if (quantity.value) {
            const qty = parseInt(quantity.value);
            
            if (qty > stock) {
                Swal.fire({
                    title: 'Stok Tidak Mencukupi!',
                    text: `Jumlah melebihi stok yang tersedia! Stok: ${stock} ${unit}`,
                    icon: 'warning',
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
                });
                quantity.value = stock;
                return;
            }
            
            const total = price * qty;
            subtotal.value = total.toLocaleString('id-ID');
            calculateTotal();
        }
    } else {
        // Clear unit label if no product selected
        unitLabel.textContent = '';
    }
}

function calculateTotal() {
    const subtotals = document.querySelectorAll('.subtotal');
    let total = 0;
    
    subtotals.forEach(subtotal => {
        if (subtotal.value) {
            total += parseInt(subtotal.value.replace(/\./g, ''));
        }
    });
    
    document.getElementById('total_amount').value = total.toLocaleString('id-ID');
}

document.getElementById('add_item').addEventListener('click', function() {
    const saleItems = document.getElementById('sale_items');
    const newItem = saleItems.querySelector('.sale-item').cloneNode(true);
    
    newItem.querySelector('.product-select').value = '';
    newItem.querySelector('.quantity-input').value = '';
    newItem.querySelector('.subtotal').value = '';
    newItem.querySelector('.unit-label').textContent = '';
    
    saleItems.appendChild(newItem);
});

document.querySelector('form').addEventListener('submit', function(e) {
    const formData = new FormData(this);
    console.log("Form data:");
    for (let pair of formData.entries()) {
        console.log(pair[0]+ ': ' + pair[1]); 
    }

    const items = document.querySelectorAll('.sale-item');
    let isValid = true;
    
    items.forEach(item => {
        const select = item.querySelector('.product-select');
        const quantity = item.querySelector('.quantity-input');
        const stock = parseInt(select.options[select.selectedIndex]?.dataset.stock || 0);
        const qty = parseInt(quantity.value || 0);
        
        if (qty > stock) {
            Swal.fire({
                title: 'Stok Tidak Mencukupi!',
                text: 'Jumlah melebihi stok yang tersedia!',
                icon: 'warning',
                confirmButtonColor: '#ffc107',
                confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
            });
            isValid = false;
            e.preventDefault(); 
            return; 
        }
    });
    
    if (!isValid) {
        e.preventDefault();
    } else {
        console.log("Form is valid, proceeding with submission.");
    }
});

function printReceipt() {
    // Simpan konten asli halaman
    var originalContents = document.body.innerHTML;
    
    // Ganti konten halaman dengan struk saja
    var printContents = document.getElementById('receipt').outerHTML;
    document.body.innerHTML = printContents;
    
    // Cetak halaman
    window.print();
    
    // Kembalikan konten asli setelah mencetak
    document.body.innerHTML = originalContents;
    
    // Redirect kembali ke halaman penjualan setelah mencetak
    setTimeout(function() {
        window.location.href = 'index.php?page=sales';
    }, 1000);
}

$(document).ready(function() {
    // Inisialisasi Select2 untuk dropdown produk sales
    function initializeSalesProductSelect2() {
        $('.product-select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari produk berdasarkan nama, kode, atau kategori...',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#addSaleModal'),
            matcher: function(params, data) {
                // Jika tidak ada term pencarian, tampilkan semua opsi
                if ($.trim(params.term) === '') {
                    return data;
                }

                // Lakukan pencarian case-insensitive pada teks option
                var searchTerm = params.term.toLowerCase();
                var optionText = data.text.toLowerCase();
                
                // Cari berdasarkan nama produk, kode, atau kategori
                if (optionText.indexOf(searchTerm) > -1) {
                    return data;
                }

                // Return null jika tidak cocok
                return null;
            },
            templateResult: function(data) {
                if (data.loading) return data.text;
                
                // Parse informasi produk dari teks option
                var $option = $(data.element);
                if (!$option.val()) return data.text; // Return placeholder
                
                var productInfo = data.text.split(' - ');
                if (productInfo.length < 4) return data.text;
                
                var name = productInfo[0];
                var code = productInfo[1].replace('Kode: ', '');
                var price = productInfo[2];
                var stock = productInfo[3];
                var additional = productInfo.length > 4 ? productInfo.slice(4).join(' - ') : '';
                
                // Template tampilan hasil pencarian
                var $result = $(
                    '<div class="select2-product-result">' +
                        '<div class="product-name fw-bold">' + name + '</div>' +
                        '<div class="product-details text-muted small">' +
                            '<span class="me-2"><i class="fas fa-barcode"></i> ' + code + '</span>' +
                            '<span class="me-2">' + price + '</span>' +
                            '<span>' + stock + '</span>' +
                        '</div>' +
                        (additional ? '<div class="product-additional text-muted small">' + additional + '</div>' : '') +
                    '</div>'
                );
                
                return $result;
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                
                // Parse nama produk untuk tampilan seleksi
                var productName = data.text.split(' - ')[0];
                return productName;
            }
        });
    }
    
    // Initialize Select2 untuk produk yang sudah ada
    initializeSalesProductSelect2();
    
    // Event handler untuk perubahan produk sales
    $(document).on('select2:select', '.product-select', function(e) {
        var selectedData = e.params.data;
        if (selectedData.id) {
            // Parse harga dari teks option
            var productInfo = selectedData.text.split(' - ');
            if (productInfo.length >= 3) {
                var priceText = productInfo[2].replace('Harga: Rp ', '').replace(/\./g, '');
                var price = parseInt(priceText);
                
                // Set harga di input row yang sama
                var row = $(this).closest('.sale-item');
                row.find('.price-input').val(price);
                
                // Get unit and stock info
                var $option = $(this).find('option:selected');
                var unit = $option.data('unit') || 'pcs';
                var stock = $option.data('stock') || 0;
                
                // Update unit label
                row.find('.unit-label').text('(' + unit + ')');
                
                // Set max quantity berdasarkan stok
                var $quantityInput = row.find('.quantity-input');
                $quantityInput.attr('max', stock);
                $quantityInput.attr('title', 'Stok tersedia: ' + stock + ' ' + unit);
                
                // Auto-fokus ke quantity
                $quantityInput.focus().select();
                
                // Hitung subtotal
                calculateSubtotal(row);
            }
        }
    });
    
    // Event handler untuk clear selection
    $(document).on('select2:clear', '.product-select', function(e) {
        var row = $(this).closest('.sale-item');
        row.find('.price-input').val('');
        row.find('.quantity-input').val('').removeAttr('max').removeAttr('title');
        row.find('.unit-label').text('');
        row.find('.subtotal').val('0');
        calculateTotal();
    });
    
    // Add item untuk sales
    $('#add_item').click(function() {
        const template = $('.sale-item:first').clone();
        template.find('input, select').val('');
        template.find('.subtotal').val('0');
        template.find('.unit-label').text('');
        
        if (!template.find('.remove-item').length) {
            template.append('<div class="col-12 mt-2"><button type="button" class="btn btn-sm btn-danger remove-item"><i class="fas fa-trash"></i> Hapus</button></div>');
        }
        $('#sale_items').append(template);
        
        // Reinitialize Select2 untuk item baru
        initializeSalesProductSelect2();
    });
    
    // Remove item untuk sales
    $(document).on('click', '.remove-item', function() {
        $(this).closest('.sale-item').remove();
        calculateTotal();
    });
    
    // Event handler untuk input quantity dan price
    $(document).on('input', '.quantity-input, .price-input', function() {
        var row = $(this).closest('.sale-item');
        calculateSubtotal(row);
    });
    
    // Event handler untuk perubahan produk non-Select2 (fallback)
    $(document).on('change', '.product-select', function() {
        // Skip jika ini adalah event dari Select2
        if ($(this).hasClass('select2-hidden-accessible')) {
            return;
        }
        
        const selectedOption = $(this).find('option:selected');
        const price = selectedOption.data('price');
        const stock = selectedOption.data('stock');
        const unit = selectedOption.data('unit') || 'pcs';
        const row = $(this).closest('.sale-item');
        
        row.find('.price-input').val(price);
        row.find('.unit-label').text('(' + unit + ')');
        
        // Set max quantity berdasarkan stok
        var $quantityInput = row.find('.quantity-input');
        $quantityInput.attr('max', stock);
        $quantityInput.attr('title', 'Stok tersedia: ' + stock + ' ' + unit);
        
        calculateSubtotal(row);
    });
    
    function calculateSubtotal(row) {
        const price = parseFloat(row.find('.price-input').val()) || 0;
        const quantity = parseFloat(row.find('.quantity-input').val()) || 0;
        const stock = parseFloat(row.find('.product-select option:selected').data('stock')) || 0;
        
        // Validasi quantity tidak melebihi stok
        if (quantity > stock && stock > 0) {
            Swal.fire({
                title: 'Stok Tidak Mencukupi!',
                text: 'Jumlah tidak boleh melebihi stok yang tersedia (' + stock + ')',
                icon: 'warning',
                confirmButtonColor: '#ffc107',
                confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
            });
            row.find('.quantity-input').val(stock);
            quantity = stock;
        }
        
        const subtotal = price * quantity;
        row.find('.subtotal').val(formatRupiah(subtotal.toString()));
        calculateTotal();
    }
    
    function calculateTotal() {
        let total = 0;
        $('.sale-item').each(function() {
            const price = parseFloat($(this).find('.price-input').val()) || 0;
            const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;
            total += price * quantity;
        });
        $('#total_amount').val(formatRupiah(total.toString()));
    }
    
    function formatRupiah(angka) {
        const number_string = angka.replace(/[^\d]/g, '').toString();
        const split = number_string.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return rupiah;
    }
    
    // Reset form ketika modal ditutup
    $('#addSaleModal').on('hidden.bs.modal', function() {
        $('form')[0].reset();
        $('.product-select').val(null).trigger('change');
        $('.subtotal').val('0');
        $('#total_amount').val('0');
        $('.unit-label').text('');
        
        // Reset ke item pertama saja
        var firstItem = $('.sale-item:first');
        $('.sale-item').not(':first').remove();
        firstItem.find('input, select').val('');
        firstItem.find('.subtotal').val('0');
        firstItem.find('.unit-label').text('');
        
        // Reinitialize Select2
        initializeSalesProductSelect2();
    });
    
    // Validasi form sebelum submit
    $('form').on('submit', function(e) {
        var hasValidItems = false;
        var customerName = $('#customer_name').val().trim();
        
        $('.sale-item').each(function() {
            var productId = $(this).find('.product-select').val();
            var quantity = $(this).find('.quantity-input').val();
            var price = $(this).find('.price-input').val();
            
            if (productId && quantity && price && quantity > 0 && price > 0) {
                hasValidItems = true;
            }
        });
        
        if (!customerName) {
            e.preventDefault();
            Swal.fire({
                title: 'Data Tidak Lengkap!',
                text: 'Silakan isi nama pelanggan terlebih dahulu!',
                icon: 'warning',
                confirmButtonColor: '#ffc107',
                confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
            });
            $('#customer_name').focus();
            return false;
        }
        
        if (!hasValidItems) {
            e.preventDefault();
            Swal.fire({
                title: 'Data Tidak Lengkap!',
                text: 'Silakan tambahkan minimal satu item penjualan yang valid!',
                icon: 'warning',
                confirmButtonColor: '#ffc107',
                confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
            });
            return false;
        }
    });
    
    <?php if (isset($saleDetail)): ?>
    $('#viewSaleModal').modal('show');
    <?php endif; ?>
    
    <?php if (isset($receiptData)): ?>
    $('#printReceiptModal').modal('show');
    $('#viewSaleModal').modal('hide');
    <?php endif; ?>
});

$(document).on('click', '#btnShowPrintReceipt', function() {
    $('#viewSaleModal').modal('hide');
    setTimeout(function() {
        $('#printReceiptModal').modal('show');
    }, 400);
});
</script>