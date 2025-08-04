<?php
require_once 'controllers/ProductController.php';
require_once 'controllers/SupplierController.php';
require_once 'controllers/PurchaseController.php';
require_once 'models/Purchase.php';
require_once 'models/Supplier.php';

$productController = new ProductController();
$supplierController = new SupplierController();
$purchaseController = new PurchaseController();

$products = $productController->getAllProducts();
$suppliers = $supplierController->getAllSuppliers();
$purchases = $purchaseController->getAllPurchases();

$message = '';
$messageType = '';

// Add CSS for consistent Select2 styling
echo '<style>
.select2-container--bootstrap-5 .select2-selection--single {
    height: calc(2.25rem + 2px) !important;
    padding: 0.375rem 0.75rem !important;
    border: 1px solid #ced4da !important;
    border-radius: 0.375rem !important;
}

.select2-container--bootstrap-5 .select2-selection__rendered {
    line-height: 1.5 !important;
    padding: 0 !important;
}

.select2-container--bootstrap-5 .select2-selection__arrow {
    height: calc(2.25rem + 2px) !important;
    right: 3px !important;
}

.select2-dropdown {
    border: 1px solid #ced4da !important;
    border-radius: 0.375rem !important;
}

.select2-container--bootstrap-5.select2-container--focus .select2-selection--single {
    border-color: #86b7fe !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
}

.select2-product-result {
    padding: 0.5rem !important;
}

.select2-product-result .product-name {
    font-weight: 600 !important;
    margin-bottom: 0.25rem !important;
}

.select2-product-result .product-details {
    font-size: 0.875rem !important;
    color: #6c757d !important;
}

/* Ensure consistent styling for all purchase items */
.purchase-item {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 1rem;
    background-color: #f8f9fa;
}

.purchase-item:first-child {
    background-color: #fff;
}
</style>';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_purchase') {
        $supplierId = $_POST['supplier_id'];
        
        // Jika user memilih "new" dan mengisi nama supplier baru
        if ($supplierId == 'new' && !empty($_POST['new_supplier_name'])) {
            $supplierData = ['name' => $_POST['new_supplier_name']];
            $supplier = new Supplier();
            $newSupplierId = $supplier->create($supplierData);
            
            if ($newSupplierId) {
                $supplierId = $newSupplierId;
            } else {
                $message = 'Gagal menambahkan supplier baru';
                $messageType = 'danger';
            }
        }
        
        if (!empty($supplierId) && $supplierId != 'new') {
            $purchaseData = [
                'supplier_id' => $supplierId,
                'payment_method' => $_POST['payment_method'],
                'items' => []
            ];
            
            $productIds = $_POST['product_id'];
            $quantities = $_POST['quantity'];
            $prices = $_POST['price'];
            
            for ($i = 0; $i < count($productIds); $i++) {
                if (!empty($productIds[$i]) && !empty($quantities[$i]) && !empty($prices[$i])) {
                    $purchaseData['items'][] = [
                        'product_id' => $productIds[$i],
                        'quantity' => $quantities[$i],
                        'price' => $prices[$i]
                    ];
                }
            }
            
            $result = $purchaseController->createPurchase($purchaseData);
            
            if ($result['success']) {
                $message = $result['message'];  
                $messageType = 'success';
                $purchases = $purchaseController->getAllPurchases();
                $suppliers = $supplierController->getAllSuppliers(); // Refresh supplier list
            } else {
                $message = $result['message'];
                $messageType = 'danger';
            }
        } elseif (empty($message)) {
            $message = 'Pilih supplier atau isi nama supplier baru';
            $messageType = 'danger';
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
    $purchaseId = $_GET['id'];
    $purchaseDetail = $purchaseController->getPurchaseById($purchaseId);
}
?>

<!-- Alert Message -->
<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Tombol Tambah Pembelian -->
<div class="mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPurchaseModal">
        <i class="fas fa-plus"></i> Tambah Pembelian
    </button>
</div>

<!-- Tabel Pembelian -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-custom">Daftar Pembelian</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($purchases as $purchase): ?>
                        <tr>
                            <td><?= $purchase['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($purchase['date'])) ?></td>
                            <td><?= $purchase['supplier_name'] ?></td>
                            <td>Rp <?= number_format($purchase['total'], 0, ',', '.') ?></td>
                            <td>
                                <?php if (isset($purchase['payment_method']) && $purchase['payment_method'] == 'cash'): ?>
                                    <span class="badge bg-success">Tunai</span>
                                <?php elseif (isset($purchase['payment_method']) && $purchase['payment_method'] == 'credit'): ?>
                                    <span class="badge bg-warning">Kredit</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?page=purchases&action=view&id=<?= $purchase['id'] ?>" class="btn btn-sm btn-info">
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

<!-- Modal Tambah Pembelian -->
<div class="modal fade" id="addPurchaseModal" tabindex="-1" aria-labelledby="addPurchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPurchaseModalLabel">Tambah Pembelian Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_purchase">
                    
                    <div class="mb-3">
                        <label for="supplier_id" class="form-label">Supplier</label>
                        <input type="text" class="form-control mb-2" id="purchase_supplier_search" placeholder="Cari supplier...">
                        <select class="form-select" id="supplier_id" name="supplier_id" required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?= $supplier['id'] ?>"><?= $supplier['name'] ?></option>
                            <?php endforeach; ?>
                            <option value="new">Tambah Supplier Baru...</option>
                        </select>
                        <input type="text" class="form-control mt-2" id="purchase_new_supplier_name" name="new_supplier_name" placeholder="Nama Supplier Baru" style="display:none;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="cash">Tunai</option>
                            <option value="credit">Kredit</option>
                        </select>
                    </div>
                    
                    <hr>
                    
                    <h6>Item Pembelian</h6>
                    <div id="purchase_items">
                        <div class="row mb-3 purchase-item">
                            <div class="col-md-4">
                                <label class="form-label">Produk</label>
                                <select class="form-select product-select" name="product_id[]" required>
                                    <option value="">-- Cari produk berdasarkan nama, kode, atau kategori --</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product['id'] ?>" data-price="<?= $product['price'] ?>">
                                            <?= htmlspecialchars($product['name']) ?> - 
                                            Kode: <?= htmlspecialchars($product['code']) ?> - 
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
                                <label class="form-label">Harga Beli</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control price-input" name="price[]" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Jumlah</label>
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
                                <label class="form-label">Total Pembelian</label>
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

<!-- Modal Detail Pembelian -->
<?php if (isset($purchaseDetail)): ?>
<div class="modal fade" id="viewPurchaseModal" tabindex="-1" aria-labelledby="viewPurchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewPurchaseModalLabel">Detail Pembelian #<?= $purchaseDetail['id'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($purchaseDetail['date'])) ?></p>
                        <p><strong>Supplier:</strong> <?= $purchaseDetail['supplier_name'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <?php if ($purchaseDetail['status'] == 'completed'): ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php elseif ($purchaseDetail['status'] == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= $purchaseDetail['status'] ?></span>
                            <?php endif; ?>
                        </p>
                        <p><strong>Total:</strong> Rp <?= number_format($purchaseDetail['total'], 0, ',', '.') ?></p>
                    </div>
                </div>
                
                <h6>Item Pembelian</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga Beli</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($purchaseDetail['details'] as $item): ?>
                                <tr>
                                    <td><?= $item['product_name'] ?></td>
                                    <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th>Rp <?= number_format($purchaseDetail['total'], 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printPurchaseReceipt()">
                    <i class="fas fa-print"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Cetak Struk Pembelian -->
<?php if (isset($purchaseDetail)): ?>
<style>
/* Style untuk preview struk di modal */
#purchase-receipt {
    font-family: 'Courier New', monospace;
    font-size: 12px;
    line-height: 1.3;
    max-width: 350px;
    margin: 0 auto;
    padding: 15px;
    background: white;
    border: 1px solid #ddd;
}

.purchase-receipt-header {
    text-align: center;
    margin-bottom: 15px;
    border-bottom: 1px dashed #000;
    padding-bottom: 10px;
}

.purchase-receipt-header h2 {
    font-size: 16px;
    margin: 0 0 5px 0;
    font-weight: bold;
}

.purchase-receipt-header div {
    font-size: 11px;
    margin-bottom: 2px;
}

.purchase-receipt-info {
    margin-bottom: 15px;
    font-size: 12px;
}

.purchase-receipt-info div {
    margin-bottom: 3px;
    display: flex;
    justify-content: space-between;
}

.purchase-receipt-divider {
    border-bottom: 1px dashed #000;
    margin: 10px 0;
}

.purchase-receipt-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
    margin-bottom: 10px;
}

.purchase-receipt-table th {
    text-align: left;
    padding: 5px 2px;
    border-bottom: 1px dashed #000;
    font-weight: bold;
}

.purchase-receipt-table td {
    padding: 3px 2px;
    vertical-align: top;
}

.purchase-receipt-table .text-right {
    text-align: right;
}

.purchase-receipt-table .text-center {
    text-align: center;
}

.purchase-receipt-total {
    margin-top: 10px;
    padding-top: 5px;
    border-top: 1px dashed #000;
}

.purchase-receipt-total div {
    display: flex;
    justify-content: space-between;
    font-weight: bold;
    font-size: 13px;
}

.purchase-receipt-footer {
    margin-top: 15px;
    text-align: center;
    font-size: 11px;
    border-top: 1px dashed #000;
    padding-top: 10px;
}

/* Style untuk cetak */
@media print {
    @page { 
        margin: 10mm; 
        size: A4; 
    }
    
    body * { 
        visibility: hidden !important; 
    }
    
    #purchase-receipt, #purchase-receipt * { 
        visibility: visible !important; 
    }
    
    #purchase-receipt {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        max-width: 400px !important;
        margin: 0 auto !important;
        padding: 2rem !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
        background: white !important;
        border: 2px solid #e9ecef !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        color: #000 !important;
    }
    
    .modal, .modal-dialog, .modal-content, .modal-header, .modal-footer, .btn {
        display: none !important;
    }
    
    .purchase-receipt-header {
        text-align: center !important;
        margin-bottom: 1.5rem !important;
        padding-bottom: 1rem !important;
        border-bottom: 2px solid #007bff !important;
    }
    
    .purchase-receipt-header h2 {
        font-size: 24px !important;
        font-weight: 700 !important;
        color: #007bff !important;
        margin-bottom: 0.5rem !important;
    }
    
    .purchase-receipt-info {
        margin-bottom: 1.5rem !important;
        background: #f8f9fa !important;
        padding: 1rem !important;
        border-radius: 8px !important;
        border-left: 4px solid #007bff !important;
    }
    
    .purchase-receipt-info div {
        display: flex !important;
        justify-content: space-between !important;
        margin-bottom: 0.5rem !important;
        font-size: 14px !important;
    }
    
    .purchase-receipt-divider {
        border: none !important;
        border-top: 1px solid #dee2e6 !important;
        margin: 1rem 0 !important;
    }
    
    .purchase-receipt-table {
        width: 100% !important;
        margin-bottom: 1.5rem !important;
        border-collapse: collapse !important;
    }
    
    .purchase-receipt-table th {
        background: #007bff !important;
        color: white !important;
        padding: 0.75rem 0.5rem !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        text-align: left !important;
    }
    
    .purchase-receipt-table td {
        padding: 0.75rem 0.5rem !important;
        border-bottom: 1px solid #dee2e6 !important;
        font-size: 13px !important;
    }
    
    .purchase-receipt-table tbody tr:nth-child(even) {
        background: #f8f9fa !important;
    }
    
    .purchase-receipt-total {
        background: #e3f2fd !important;
        padding: 1rem !important;
        border-radius: 8px !important;
        margin-bottom: 1.5rem !important;
        border: 2px solid #007bff !important;
    }
    
    .purchase-receipt-total div {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #007bff !important;
    }
    
    .purchase-receipt-footer {
        text-align: center !important;
        margin-top: 2rem !important;
        padding-top: 1rem !important;
        border-top: 1px solid #dee2e6 !important;
        font-size: 12px !important;
        color: #6c757d !important;
    }
    
    .purchase-receipt-footer p {
        margin: 0.5rem 0 !important;
    }
}
</style>

<div class="modal fade" id="printPurchaseModal" tabindex="-1" aria-labelledby="printPurchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printPurchaseModalLabel">Struk Pembelian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="purchase-receipt" style="max-width: 400px; margin: 0 auto; padding: 2rem; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: white; border: 2px solid #e9ecef; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); color: #000;">
                    <!-- Header Toko -->
                    <div class="purchase-receipt-header" style="text-align: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #007bff;">
                        <h2 style="font-size: 24px; font-weight: 700; color: #007bff; margin-bottom: 0.5rem;">Toko Sembako Supri</h2>
                        <div style="font-size: 14px; color: #6c757d;">Jalan Tanjung Baru, RT3/RW1</div>
                        <div style="font-size: 14px; color: #6c757d;">Desa Tambusai Barat</div>
                        <div style="font-size: 14px; color: #6c757d; margin-top: 0.5rem; font-weight: 600;">NOTA PEMBELIAN</div>
                    </div>
                    
                    <!-- Info Transaksi -->
                    <div class="purchase-receipt-info" style="margin-bottom: 1.5rem; background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #007bff;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>No Transaksi:</strong></span>
                            <span style="color: #000;"><?= $purchaseDetail['id'] ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>Tanggal:</strong></span>
                            <span style="color: #000;">
                                <?php 
                                // Parse tanggal dari format d/m/Y H:i ke format yang diinginkan
                                $dateStr = $purchaseDetail['date'];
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
                            <span style="font-weight: 600; color: #333;"><strong>Supplier:</strong></span>
                            <span style="color: #000;"><?= $purchaseDetail['supplier_name'] ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 14px;">
                            <span style="font-weight: 600; color: #333;"><strong>Status:</strong></span>
                            <span style="color: #000;">
                                <?php if ($purchaseDetail['status'] == 'completed'): ?>
                                    <span style="color: #28a745; font-weight: 600;">Selesai</span>
                                <?php elseif ($purchaseDetail['status'] == 'pending'): ?>
                                    <span style="color: #ffc107; font-weight: 600;">Pending</span>
                                <?php else: ?>
                                    <?= $purchaseDetail['status'] ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    
                    <hr style="border: none; border-top: 1px solid #dee2e6; margin: 1rem 0;">
                    
                    <!-- Items -->
                    <div style="margin-bottom: 1.5rem;">
                        <h6 style="color: #007bff; font-weight: 600; margin-bottom: 1rem; font-size: 16px;">Daftar Barang</h6>
                        <?php foreach ($purchaseDetail['details'] as $item): ?>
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
                            <span style="font-size: 18px; font-weight: 700; color: #007bff;">TOTAL PEMBELIAN:</span>
                            <span style="font-size: 20px; font-weight: 700; color: #007bff;">Rp <?= number_format($purchaseDetail['total'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #dee2e6;">
                        <p style="margin: 0.5rem 0; font-size: 14px; color: #007bff; font-weight: 600;">Terima kasih atas kerjasamanya!</p>
                        <p style="margin: 0.5rem 0; font-size: 12px; color: #6c757d;">Barang sudah diterima dalam keadaan baik</p>
                        <p style="margin: 0.5rem 0; font-size: 12px; color: #6c757d;">~ Toko Sembako Supri ~</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printPurchaseReceipt()">Cetak</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
$(document).ready(function() {
    // Inisialisasi Select2 untuk dropdown produk
    function initializeProductSelect2() {
        console.log('Initializing Select2 for product dropdowns...');
        
        // Destroy existing Select2 instances first
        $('.product-select').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                console.log('Destroying existing Select2 on:', $(this).attr('id') || 'unnamed element');
                try {
                    $(this).select2('destroy');
                } catch (error) {
                    console.warn('Error destroying Select2:', error);
                }
            }
        });
        
        // Clear any existing Select2 containers
        $('.select2-container').remove();
        
        // Initialize Select2 pada semua dropdown produk
        $('.product-select').each(function(index) {
            const $select = $(this);
            const elementId = $select.attr('id') || ('product_select_' + index + '_' + Date.now());
            $select.attr('id', elementId);
            
            console.log('Initializing Select2 on element:', elementId);
            
            try {
                // Check if element is visible and in DOM
                if (!$select.is(':visible') || !$.contains(document, $select[0])) {
                    console.warn('Element not visible or not in DOM:', elementId);
                    return;
                }
                
                $select.select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Pilih produk...',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#addPurchaseModal'),
                    escapeMarkup: function(markup) {
                        return markup;
                    },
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
                        if (!$option.val()) return $('<span>' + data.text + '</span>'); // Return placeholder
                        
                        var productInfo = data.text.split(' - ');
                        if (productInfo.length < 4) return $('<span>' + data.text + '</span>');
                        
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
                
                console.log('Select2 initialized successfully on:', elementId);
                
                // Verify initialization
                if ($select.hasClass('select2-hidden-accessible')) {
                    console.log('✓ Select2 verification passed for:', elementId);
                } else {
                    console.warn('✗ Select2 verification failed for:', elementId);
                }
                
            } catch (error) {
                console.error('Error initializing Select2 on element:', elementId, error);
                // Fallback: use regular select if Select2 fails
                $select.removeClass('select2-hidden-accessible');
            }
        });
        
        console.log('Select2 initialization completed for', $('.product-select').length, 'elements');
        
        // Final verification
        const successCount = $('.product-select.select2-hidden-accessible').length;
        const totalCount = $('.product-select').length;
        console.log('Select2 success rate:', successCount + '/' + totalCount);
        
        if (successCount < totalCount) {
            console.warn('Some Select2 initializations failed, will retry...');
            // Retry failed ones after a delay
            setTimeout(function() {
                $('.product-select').not('.select2-hidden-accessible').each(function() {
                    const $failedSelect = $(this);
                    const failedId = $failedSelect.attr('id');
                    console.log('Retrying Select2 for failed element:', failedId);
                    
                    try {
                        $failedSelect.select2({
                            theme: 'bootstrap-5',
                            placeholder: 'Pilih produk...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#addPurchaseModal')
                        });
                        console.log('✓ Retry successful for:', failedId);
                    } catch (retryError) {
                        console.error('✗ Retry failed for:', failedId, retryError);
                    }
                });
            }, 1000);
        }
    }
    
    // Initialize Select2 untuk produk yang sudah ada
    initializeProductSelect2();
    
    // Event handler untuk perubahan produk
    $(document).on('select2:select', '.product-select', function(e) {
        var selectedData = e.params.data;
        if (selectedData.id) {
            // Parse harga dari teks option
            var productInfo = selectedData.text.split(' - ');
            if (productInfo.length >= 3) {
                var priceText = productInfo[2].replace('Harga: Rp ', '').replace(/\./g, '');
                var price = parseInt(priceText);
                
                // Set harga di input row yang sama
                var row = $(this).closest('.purchase-item');
                row.find('.price-input').val(price);
                
                // Auto-fokus ke quantity
                row.find('.quantity-input').focus().select();
                
                // Hitung subtotal
                calculateSubtotal(row);
            }
        }
    });
    
    // Event handler untuk clear selection
    $(document).on('select2:clear', '.product-select', function(e) {
        var row = $(this).closest('.purchase-item');
        row.find('.price-input').val('');
        row.find('.quantity-input').val('');
        row.find('.subtotal').val('0');
        calculateTotal();
    });
    
    <?php if (isset($purchaseDetail)): ?>
    $('#viewPurchaseModal').modal('show');
    <?php endif; ?>
    
    $('#add_item').click(function() {
        console.log('Adding new purchase item...');
        
        const template = $('.purchase-item:first').clone(true, true);
        
        // Clear semua values
        template.find('input').val('');
        template.find('select').val('').trigger('change');
        template.find('.subtotal').val('0');
        
        // Destroy Select2 pada template clone jika ada
        template.find('.product-select').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
            $(this).removeClass('select2-hidden-accessible');
        });
        
        // Remove any existing Select2 containers from template
        template.find('.select2-container').remove();
        
        // Generate unique ID untuk Select2
        const uniqueId = 'product_select_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        template.find('.product-select').attr('id', uniqueId);
        console.log('Generated unique ID for new item:', uniqueId);
        
        // Add remove button jika belum ada
        if (!template.find('.remove-item').length) {
            template.append('<div class="col-12 mt-2"><button type="button" class="btn btn-sm btn-danger remove-item"><i class="fas fa-trash"></i> Hapus</button></div>');
        }
        
        // Append to container
        $('#purchase_items').append(template);
        
        console.log('New item added, total items:', $('.purchase-item').length);
        
        // Initialize Select2 untuk semua dropdown produk (termasuk yang baru)
        setTimeout(function() {
            console.log('Initializing Select2 for all items after adding new item...');
            initializeProductSelect2();
            
            // Double check - jika Select2 masih gagal, coba lagi dengan delay lebih lama
            setTimeout(function() {
                $('.product-select').each(function() {
                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        console.log('Select2 not initialized on element:', $(this).attr('id'), 'trying again...');
                        try {
                            $(this).select2({
                                theme: 'bootstrap-5',
                                placeholder: 'Pilih produk...',
                                allowClear: true,
                                width: '100%',
                                dropdownParent: $('#addPurchaseModal')
                            });
                        } catch (error) {
                            console.error('Failed to initialize Select2 on retry:', error);
                        }
                    }
                });
            }, 500);
        }, 100);
    });
    
    $(document).on('click', '.remove-item', function() {
        const $item = $(this).closest('.purchase-item');
        
        // Destroy Select2 pada item yang akan dihapus
        $item.find('.product-select').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });
        
        // Remove item
        $item.remove();
        
        // Recalculate total
        calculateTotal();
        
        console.log('Item removed, remaining items:', $('.purchase-item').length);
    });
    
    // Reset form ketika modal ditutup
    $('#addPurchaseModal').on('hidden.bs.modal', function() {
        console.log('Modal hidden - resetting form');
        
        // Reset form
        $('form')[0].reset();
        
        // Destroy all Select2 instances
        $('.product-select').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });
        
        // Clear Select2 containers
        $('.select2-container').remove();
        
        // Reset values
        $('.subtotal').val('0');
        $('#total_amount').val('0');
        
        // Reset supplier search dan new supplier input
        $('#purchase_supplier_search').val('');
        $('#purchase_new_supplier_name').hide().val('').attr('required', false);
        $('#supplier_id').val('');
        
        // Reset ke item pertama saja
        var firstItem = $('.purchase-item:first');
        $('.purchase-item').not(':first').remove();
        firstItem.find('input, select').val('');
        firstItem.find('.subtotal').val('0');
        
        // Reinitialize Select2 untuk item pertama
        setTimeout(function() {
            console.log('Reinitializing Select2 after modal reset');
            initializeProductSelect2();
        }, 300);
    });
    
    // Validasi form sebelum submit
    $('form').on('submit', function(e) {
        var hasValidItems = false;
        
        $('.purchase-item').each(function() {
            var productId = $(this).find('.product-select').val();
            var quantity = $(this).find('.quantity-input').val();
            var price = $(this).find('.price-input').val();
            
            if (productId && quantity && price) {
                hasValidItems = true;
            }
        });
        
        if (!hasValidItems) {
            e.preventDefault();
            Swal.fire({
                title: 'Data Tidak Lengkap!',
                text: 'Silakan tambahkan minimal satu item pembelian!',
                icon: 'warning',
                confirmButtonColor: '#ffc107',
                confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
            });
            return false;
        }
        
        var supplierId = $('#supplier_id').val();
        if (!supplierId) {
            e.preventDefault();
            Swal.fire({
                title: 'Data Tidak Lengkap!',
                text: 'Silakan pilih supplier terlebih dahulu!',
                icon: 'warning',
                confirmButtonColor: '#ffc107',
                confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
            }).then(() => {
                $('#supplier_id').focus();
            });
            return false;
        }
    });
    
    $(document).on('change', '.product-select', function() {
        console.log('Product select changed:', $(this).attr('id'));
        
        // Handle both Select2 and regular select change
        const selectedOption = $(this).find('option:selected');
        const price = selectedOption.data('price');
        const row = $(this).closest('.purchase-item');
        
        if (price) {
            row.find('.price-input').val(price);
            calculateSubtotal(row);
            console.log('Price set to:', price, 'for row');
        }
        
        // Skip jika ini adalah event dari Select2 (akan ditangani oleh select2:select)
        if ($(this).hasClass('select2-hidden-accessible')) {
            return;
        }
    });
    
    $(document).on('input', '.quantity-input, .price-input', function() {
        const row = $(this).closest('.purchase-item');
        calculateSubtotal(row);
    });
    
    function calculateSubtotal(row) {
        const price = parseFloat(row.find('.price-input').val()) || 0;
        const quantity = parseFloat(row.find('.quantity-input').val()) || 0;
        const subtotal = price * quantity;
        row.find('.subtotal').val(formatRupiah(subtotal.toString()));
        calculateTotal();
    }
    
    function calculateTotal() {
        let total = 0;
        $('.subtotal').each(function() {
            const value = $(this).val().replace(/[^\d]/g, '');
            total += parseFloat(value) || 0;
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

    window.printPurchaseReceipt = function() {
        // Tampilkan modal cetak terlebih dahulu
        $('#viewPurchaseModal').modal('hide');
        setTimeout(function() {
            $('#printPurchaseModal').modal('show');
        }, 300);
    };

    window.printPurchaseReceipt = function() {
        // Simpan konten asli halaman
        var originalContents = document.body.innerHTML;
        
        // Ganti konten halaman dengan struk saja
        var printContents = document.getElementById('purchase-receipt').outerHTML;
        document.body.innerHTML = printContents;
        
        // Cetak halaman
        window.print();
        
        // Kembalikan konten asli setelah mencetak
        document.body.innerHTML = originalContents;
        
        // Redirect kembali ke halaman pembelian setelah mencetak
        setTimeout(function() {
            window.location.href = 'index.php?page=purchases';
        }, 1000);
    };

    $('#supplier_id').on('change', function() {
        if ($(this).val() === 'new') {
            $('#purchase_new_supplier_name').show().attr('required', true).focus();
        } else {
            $('#purchase_new_supplier_name').hide().val('').attr('required', false);
        }
    });
    
    // Function untuk load suppliers via AJAX untuk purchases
    function loadPurchaseSuppliers() {
        $.get('ajax/get_suppliers.php', function(data) {
            if (data.success) {
                var dropdown = $('#supplier_id');
                
                // Clear existing options except default
                dropdown.find('option:not(:first)').remove();
                
                // Add suppliers to dropdown
                $.each(data.data, function(index, supplier) {
                    dropdown.append('<option value="' + supplier.id + '">' + supplier.text + '</option>');
                });
                
                // Add "Tambah Supplier Baru" option
                dropdown.append('<option value="new">Tambah Supplier Baru...</option>');
                
                console.log('Loaded suppliers:', data.data.length);
            }
        }).fail(function() {
            console.log('Failed to load suppliers via AJAX');
        });
    }
    
    // Load suppliers saat halaman dimuat
    loadPurchaseSuppliers();
    
    // Handle search untuk purchase modal - simple approach
    $('#purchase_supplier_search').on('input', function() {
        var searchTerm = $(this).val().toLowerCase();
        var dropdown = $('#supplier_id');
        
        console.log('Searching for:', searchTerm);
        
        // Filter options dalam dropdown
        dropdown.find('option').each(function() {
            var optionText = $(this).text().toLowerCase();
            var optionValue = $(this).val();
            
            if (optionValue === '' || optionValue === 'new') {
                // Selalu tampilkan option kosong dan "Tambah Supplier Baru"
                $(this).show();
            } else if (searchTerm === '' || optionText.includes(searchTerm)) {
                $(this).show();
                console.log('Showing option:', $(this).text());
            } else {
                $(this).hide();
                console.log('Hiding option:', $(this).text());
            }
        });
        
        // Auto-select jika hanya ada satu hasil
        var visibleOptions = dropdown.find('option:visible').not('[value=""], [value="new"]');
        console.log('Visible supplier options:', visibleOptions.length);
        
        if (visibleOptions.length === 1 && searchTerm.length > 2) {
            dropdown.val(visibleOptions.first().val());
            console.log('Auto-selected:', visibleOptions.first().text());
        }
    });
    
    // Clear search ketika dropdown dipilih manual
    $('#supplier_id').on('change', function() {
        if ($(this).val() !== '' && $(this).val() !== 'new') {
            $('#purchase_supplier_search').val('');
        }
    });
    
    // Reload suppliers ketika modal dibuka (untuk data terbaru)
    $('#addPurchaseModal').on('show.bs.modal', function() {
        console.log('Modal opening - loading suppliers and preparing for Select2');
        loadPurchaseSuppliers();
    });
    
    // Initialize Select2 ketika modal sudah sepenuhnya terbuka
    $('#addPurchaseModal').on('shown.bs.modal', function() {
        console.log('Modal fully opened - initializing Select2');
        
        // Ensure DOM is ready
        setTimeout(function() {
            console.log('DOM ready - initializing Select2 for all product dropdowns');
            initializeProductSelect2();
            
            // Additional verification after a delay
            setTimeout(function() {
                var uninitializedSelects = $('.product-select').not('.select2-hidden-accessible');
                if (uninitializedSelects.length > 0) {
                    console.warn('Found uninitialized selects after modal open, trying again...', uninitializedSelects.length);
                    uninitializedSelects.each(function() {
                        var $select = $(this);
                        var selectId = $select.attr('id') || 'unnamed';
                        console.log('Force initializing Select2 for:', selectId);
                        
                        try {
                            $select.select2({
                                theme: 'bootstrap-5',
                                placeholder: 'Pilih produk...',
                                allowClear: true,
                                width: '100%',
                                dropdownParent: $('#addPurchaseModal')
                            });
                            console.log('✓ Force initialization successful for:', selectId);
                        } catch (error) {
                            console.error('✗ Force initialization failed for:', selectId, error);
                        }
                    });
                }
            }, 1000);
        }, 300);
    });

    // Handle submit form tambah supplier
    $('#formAddSupplier').on('submit', function(e) {
        e.preventDefault();
        var data = {
            action: 'add_supplier',
            name: $('#new_supplier_name_modal').val()
        };
        
        $.ajax({
            url: 'controllers/SupplierController.php',
            type: 'POST',
            data: data,
            success: function(response) {
                try {
                    var res = JSON.parse(response);
                    if (res.success) {
                        // Reload suppliers untuk dropdown terbaru
                        loadPurchaseSuppliers();
                        
                        // Select supplier yang baru ditambahkan
                        setTimeout(function() {
                            $('#supplier_id').val(res.supplier_id);
                        }, 100);
                        
                        $('#addSupplierModal').modal('hide');
                        $('#formAddSupplier')[0].reset();
                        
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Supplier berhasil ditambahkan!',
                            icon: 'success',
                            confirmButtonColor: '#28a745',
                            confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: res.message || 'Gagal menambah supplier',
                            icon: 'error',
                            confirmButtonColor: '#dc3545',
                            confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                        });
                    }
                } catch (e) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Gagal menambah supplier',
                        icon: 'error',
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Gagal menambah supplier',
                    icon: 'error',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                });
            }
        });
    });

    // Clean up modal event handlers ketika modal ditutup
});
</script>