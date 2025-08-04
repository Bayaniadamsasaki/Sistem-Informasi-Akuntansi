<!-- Hutang Supplier Content -->
<style>
/* Enhanced Border Left Cards */
.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
    background: linear-gradient(135deg, rgba(231, 74, 59, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
}

.border-left-danger::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #e74a3b 0%, #fd79a8 100%);
    box-shadow: 0 0 20px rgba(231, 74, 59, 0.5);
}

.border-left-danger:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(231, 74, 59, 0.2);
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
    background: linear-gradient(135deg, rgba(246, 194, 62, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
}

.border-left-warning::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #f6c23e 0%, #ffeaa7 100%);
    box-shadow: 0 0 20px rgba(246, 194, 62, 0.5);
}

.border-left-warning:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(246, 194, 62, 0.2);
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
    background: linear-gradient(135deg, rgba(28, 200, 138, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
}

.border-left-success::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #1cc88a 0%, #36d1dc 100%);
    box-shadow: 0 0 20px rgba(28, 200, 138, 0.5);
}

.border-left-success:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(28, 200, 138, 0.2);
}

.border-left-info {
    border-left: 0.25rem solid #4fc3f7 !important;
    background: linear-gradient(135deg, rgba(79, 195, 247, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
}

.border-left-info::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #4fc3f7 0%, #81d4fa 100%);
    box-shadow: 0 0 20px rgba(79, 195, 247, 0.5);
}

.border-left-info:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(79, 195, 247, 0.2);
}

/* Enhanced Typography */
.text-gray-800 {
    color: #2d3748 !important;
    font-weight: 600;
}

.h5 {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(45deg, #4ecdc4, #44a08d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Enhanced Shadows */
.shadow {
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
    transition: all 0.4s ease;
}

.shadow:hover {
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
}

/* Enhanced Badges */
.badge-overdue {
    background: linear-gradient(45deg, #dc3545, #e74c3c);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.badge-due-soon {
    background: linear-gradient(45deg, #ffc107, #f39c12);
    color: #212529;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.badge-current {
    background: linear-gradient(45deg, #28a745, #27ae60);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* Enhanced Icons */
.fa-2x {
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    transition: all 0.3s ease;
}

.card:hover .fa-2x {
    transform: scale(1.1) rotate(5deg);
}

/* Enhanced Info Alert */
.alert-info {
    background: linear-gradient(135deg, rgba(79, 195, 247, 0.15) 0%, rgba(255, 255, 255, 0.95) 100%);
    border: none;
    border-left: 4px solid #4fc3f7;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 25px rgba(79, 195, 247, 0.1);
}
</style>

<div class="row">
    <div class="col-12">
        <!-- Alert Container -->
        <div id="alertContainer"></div>
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Total Hutang
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalPayables">Rp 0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Jatuh Tempo
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="overdueCount">0</div>
                                <small class="text-muted">hutang</small>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Sudah Dibayar
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="paidCount">0</div>
                                <small class="text-muted">hutang</small>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Transaksi
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalCount">0</div>
                                <small class="text-muted">hutang</small>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-list fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Hutang Otomatis -->
        <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <div>
                <strong>Informasi:</strong> Hutang akan otomatis dibuat ketika melakukan <strong>Pembelian Kredit</strong>. 
                Tidak perlu menambah hutang manual lagi.
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-credit-card me-2"></i>Daftar Hutang Supplier
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="payablesTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Jumlah</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="payablesTableBody">
                            <!-- Data will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Hutang -->
<div class="modal fade" id="editPayableModal" tabindex="-1" aria-labelledby="editPayableModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPayableModalLabel">
                    <i class="fas fa-edit me-2"></i>Edit Hutang Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPayableForm">
                <div class="modal-body">
                    <input type="hidden" id="editPayableId" name="id">
                    
                    <div class="mb-3">
                        <label for="editSupplierId" class="form-label">Supplier *</label>
                        <select class="form-control" id="editSupplierId" name="supplier_id" required>
                            <option value="">Pilih Supplier</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editAmount" class="form-label">Jumlah Hutang *</label>
                        <input type="number" class="form-control" id="editAmount" name="amount" 
                               placeholder="Masukkan jumlah hutang" required min="0" step="1">
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDate" class="form-label">Tanggal Hutang *</label>
                        <input type="date" class="form-control" id="editDate" name="date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDueDate" class="form-label">Tanggal Jatuh Tempo</label>
                        <input type="date" class="form-control" id="editDueDate" name="due_date">
                    </div>
                    
                    <div class="mb-3">
                        <label for="editNotes" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="editNotes" name="notes" rows="3" 
                                  placeholder="Masukkan keterangan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Hutang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Print Hutang -->
<div class="modal fade" id="printPayableModal" tabindex="-1" aria-labelledby="printPayableModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printPayableModalLabel">
                    <i class="fas fa-receipt me-2"></i>Nota Hutang Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="payable-receipt" style="max-width: 400px; margin: 0 auto; padding: 2rem; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important; background: white !important; border: 2px solid #e9ecef; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); color: #000 !important;">
                    <!-- Header Toko -->
                    <div class="payable-receipt-header" style="text-align: center !important; margin-bottom: 1.5rem !important; padding-bottom: 1rem !important; border-bottom: 2px solid #dc3545 !important;">
                        <h2 style="font-size: 24px !important; font-weight: 700 !important; color: #dc3545 !important; margin-bottom: 0.5rem !important;">Toko Sembako Supri</h2>
                        <div style="font-size: 14px; color: #6c757d;">Jalan Tanjung Baru, RT3/RW1</div>
                        <div style="font-size: 14px; color: #6c757d;">Desa Tambusai Barat</div>
                        <div style="font-size: 14px; color: #6c757d; margin-top: 0.5rem; font-weight: 600;">NOTA HUTANG SUPPLIER</div>
                    </div>
                    
                    <!-- Info Transaksi -->
                    <div class="payable-receipt-info" style="margin-bottom: 1.5rem !important; background: #f8f9fa !important; padding: 1rem !important; border-radius: 8px !important; border-left: 4px solid #dc3545 !important;">
                        <div style="display: flex !important; justify-content: space-between !important; margin-bottom: 0.5rem !important; font-size: 14px !important;">
                            <span style="font-weight: 600 !important; color: #333 !important;"><strong>No Hutang:</strong></span>
                            <span style="color: #000 !important;" id="p-id"></span>
                        </div>
                        <div style="display: flex !important; justify-content: space-between !important; margin-bottom: 0.5rem !important; font-size: 14px !important;">
                            <span style="font-weight: 600 !important; color: #333 !important;"><strong>Tanggal:</strong></span>
                            <span style="color: #000 !important;" id="p-date"></span>
                        </div>
                        <div style="display: flex !important; justify-content: space-between !important; margin-bottom: 0.5rem !important; font-size: 14px !important;">
                            <span style="font-weight: 600 !important; color: #333 !important;"><strong>Supplier:</strong></span>
                            <span style="color: #000 !important;" id="p-supplier"></span>
                        </div>
                        <div style="display: flex !important; justify-content: space-between !important; margin-bottom: 0.5rem !important; font-size: 14px !important;">
                            <span style="font-weight: 600 !important; color: #333 !important;"><strong>Jatuh Tempo:</strong></span>
                            <span style="color: #000 !important;" id="p-due-date"></span>
                        </div>
                        <div style="display: flex !important; justify-content: space-between !important; margin-bottom: 0.5rem !important; font-size: 14px !important;">
                            <span style="font-weight: 600 !important; color: #333 !important;"><strong>Status:</strong></span>
                            <span style="color: #000 !important;" id="p-status"></span>
                        </div>
                    </div>
                    
                    <!-- Total Hutang -->
                    <div style="background: #f8d7da !important; padding: 1rem !important; border-radius: 8px !important; margin-bottom: 1.5rem !important; border: 2px solid #dc3545 !important;">
                        <div style="display: flex !important; justify-content: space-between !important; align-items: center !important;">
                            <span style="font-size: 18px !important; font-weight: 700 !important; color: #dc3545 !important;">TOTAL HUTANG:</span>
                            <span style="font-size: 20px !important; font-weight: 700 !important; color: #dc3545 !important;" id="p-amount"></span>
                        </div>
                    </div>
                    
                    <hr style="border: none; border-top: 1px solid #dee2e6; margin: 1rem 0;">
                    
                    <!-- Keterangan -->
                    <div style="margin-bottom: 1.5rem; background: #fff3cd; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107;">
                        <div style="font-weight: 600; color: #856404; margin-bottom: 0.5rem;">Keterangan:</div>
                        <div style="color: #856404; font-style: italic;" id="p-notes"></div>
                    </div>
                    
                    <!-- Footer -->
                    <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #dee2e6;">
                        <p style="margin: 0.5rem 0; font-size: 14px; color: #dc3545; font-weight: 600;">Harap segera melunasi hutang ini</p>
                        <p style="margin: 0.5rem 0; font-size: 12px; color: #6c757d;">Hubungi kami untuk konfirmasi pembayaran</p>
                        <p style="margin: 0.5rem 0; font-size: 12px; color: #6c757d;">~ Toko Sembako Supri ~</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
                <button type="button" class="btn btn-primary" onclick="printSinglePayable()">
                    <i class="fas fa-print me-1"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Style untuk cetak hutang */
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
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
        color: #000 !important;
        background: white !important;
    }
    
    .payable-receipt-header h2 {
        color: #dc3545 !important;
        font-size: 24px !important;
        font-weight: 700 !important;
        text-align: center !important;
        margin-bottom: 0.5rem !important;
    }
    
    .payable-receipt-header {
        text-align: center !important;
        margin-bottom: 1.5rem !important;
        padding-bottom: 1rem !important;
        border-bottom: 2px solid #dc3545 !important;
    }
    
    .payable-receipt-info {
        background: #f8f9fa !important;
        padding: 1rem !important;
        border-radius: 8px !important;
        border-left: 4px solid #dc3545 !important;
        margin-bottom: 1.5rem !important;
    }
}
</style>

    <script>
    $(document).ready(function() {
        // Load initial data
        loadPayables();
        // Functions
        function loadPayables() {
            console.log('Loading payables data...');
            
            $.get('actions/payable_actions.php?action=getAll')
                .done(function(response) {
                    console.log('Raw response:', response);
                    
                    try {
                        let payables;
                        if (typeof response === 'string') {
                            console.log('Parsing string response');
                            payables = JSON.parse(response);
                        } else {
                            console.log('Using object response');
                            payables = response;
                        }
                        
                        console.log('Parsed payables:', payables);
                        
                        // Check if it's an error response
                        if (payables && payables.success === false) {
                            $('#payablesTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error: ' + payables.message + '</td></tr>');
                            return;
                        }
                        
                        // Check if it's an array (direct data) or an object with success property
                        if (Array.isArray(payables)) {
                            console.log('Processing array data with', payables.length, 'items');
                            updateSummary(payables);
                            populateTable(payables);
                        } else if (payables && payables.success && payables.data) {
                            console.log('Processing success response with data');
                            updateSummary(payables.data);
                            populateTable(payables.data);
                        } else {
                            console.log('Unknown response format:', payables);
                            $('#payablesTableBody').html('<tr><td colspan="7" class="text-center text-danger">Format response tidak dikenal. Response: ' + JSON.stringify(payables) + '</td></tr>');
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                        console.log('Raw response that caused error:', response);
                        $('#payablesTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error parsing data: ' + e.message + '</td></tr>');
                    }
                })
                .fail(function(xhr, status, error) {
                    console.error('AJAX request failed:', status, error);
                    console.log('XHR object:', xhr);
                    $('#payablesTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading data: ' + error + ' (Status: ' + status + ')</td></tr>');
                });
        }

        function populateTable(payables) {
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#payablesTable')) {
                $('#payablesTable').DataTable().destroy();
            }
            
            // Clear table body
            $('#payablesTableBody').empty();
            
            if (payables.length === 0) {
                $('#payablesTableBody').html('<tr><td colspan="7" class="text-center">Tidak ada data hutang</td></tr>');
                return;
            }
            
            // Add rows
            payables.forEach(function(item) {
                const statusBadge = getStatusBadge(item.status, item.due_date);
                const actions = getPayableActions(item);
                
                const row = `
                    <tr>
                        <td>${formatDate(item.date)}</td>
                        <td>${item.supplier_name || 'Supplier Tidak Dikenal'}</td>
                        <td class="text-right">${formatCurrency(item.amount)}</td>
                        <td>${formatDate(item.due_date)}</td>
                        <td class="text-center">${statusBadge}</td>
                        <td>${item.notes || '-'}</td>
                        <td class="text-center">${actions}</td>
                    </tr>
                `;
                $('#payablesTableBody').append(row);
            });
            
            // Reinitialize DataTable
            $('#payablesTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
                },
                pageLength: 25,
                responsive: true,
                order: [[0, 'desc']], // Urutkan berdasarkan kolom tanggal (index 0) secara descending
                columnDefs: [
                    { targets: -1, orderable: false }
                ]
            });
        }

        function updateSummary(payables) {
            let totalAmount = 0;
            let overdueCount = 0;
            let paidCount = 0;
            let totalCount = payables.length;
            
            const today = new Date();
            
            payables.forEach(function(item) {
                totalAmount += parseFloat(item.amount);
                
                if (item.status === 'paid') {
                    paidCount++;
                } else {
                    const dueDate = new Date(item.due_date);
                    if (dueDate < today) {
                        overdueCount++;
                    }
                }
            });

            $('#totalPayables').text(formatCurrency(totalAmount));
            $('#overdueCount').text(overdueCount);
            $('#paidCount').text(paidCount);
            $('#totalCount').text(totalCount);
        }

        function getStatusBadge(status, dueDate) {
            const today = new Date();
            const due = new Date(dueDate);
            const diffDays = Math.ceil((due - today) / (1000 * 60 * 60 * 24));

            if (status === 'paid') {
                return '<span class="badge bg-success">Lunas</span>';
            } else if (diffDays < 0) {
                return '<span class="badge badge-overdue">Jatuh Tempo</span>';
            } else if (diffDays <= 7) {
                return '<span class="badge badge-due-soon">Hampir Jatuh Tempo</span>';
            } else {
                return '<span class="badge badge-current">Belum Jatuh Tempo</span>';
            }
        }

        function getPayableActions(item) {
            let actions = '<div class="btn-group btn-group-sm" role="group">';
            
            if (item.status !== 'paid') {
                actions += `<button class="btn btn-success btn-sm" onclick="markAsPaid(${item.id})" title="Bayar Hutang">
                    <i class="fas fa-check"></i>
                </button>`;
            }
            
            actions += `<button class="btn btn-info btn-sm" onclick="printPayable(${item.id})" title="Cetak Nota Hutang">
                <i class="fas fa-print"></i>
            </button>`;
            
            actions += `<button class="btn btn-warning btn-sm" onclick="editPayable(${item.id})" title="Edit Hutang">
                <i class="fas fa-edit"></i>
            </button>`;
            
            actions += '</div>';
            return actions;
        }

        // Global functions for button actions
        window.markAsPaid = function(id) {
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                text: 'Tandai hutang ini sebagai sudah dibayar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check me-1"></i>Ya, Sudah Dibayar',
                cancelButtonText: '<i class="fas fa-times me-1"></i>Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: 'actions/payable_actions.php?action=markAsPaid',
                        type: 'POST',
                        data: { id: id },
                        timeout: 10000, // 10 second timeout
                        success: function(response) {
                            console.log('Response received:', response);
                            try {
                                let result;
                                if (typeof response === 'string') {
                                    result = JSON.parse(response);
                                } else {
                                    result = response;
                                }
                                
                                if (result.success) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: result.message,
                                        icon: 'success',
                                        confirmButtonColor: '#28a745',
                                        confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
                                    }).then(() => {
                                        loadPayables();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Gagal!',
                                        text: result.message || 'Pembayaran gagal diproses',
                                        icon: 'error',
                                        confirmButtonColor: '#dc3545',
                                        confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                                    });
                                }
                            } catch (e) {
                                console.error('Error parsing response:', e, 'Raw response:', response);
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: 'Response tidak valid: ' + e.message,
                                    icon: 'error',
                                    confirmButtonColor: '#dc3545',
                                    confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', status, error, xhr.responseText);
                            let errorMessage = 'Terjadi kesalahan sistem';
                            
                            if (status === 'timeout') {
                                errorMessage = 'Request timeout - operasi mungkin masih diproses';
                            } else if (xhr.responseText) {
                                errorMessage = 'Error: ' + xhr.responseText;
                            }
                            
                            Swal.fire({
                                title: 'Error!',
                                text: errorMessage,
                                icon: 'error',
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                            }).then(() => {
                                // Reload data anyway in case the operation succeeded
                                loadPayables();
                            });
                        }
                    });
                }
            });
        };

        window.editPayable = function(id) {
            // Load suppliers first
            loadSuppliersForEdit().then(() => {
                // Get payable data
                $.get(`actions/payable_actions.php?action=getById&id=${id}`)
                    .done(function(response) {
                        try {
                            let payable;
                            if (typeof response === 'string') {
                                payable = JSON.parse(response);
                            } else {
                                payable = response;
                            }
                            
                            if (payable && payable.id) {
                                // Fill form with data
                                $('#editPayableId').val(payable.id);
                                $('#editSupplierId').val(payable.supplier_id);
                                $('#editAmount').val(payable.amount);
                                $('#editDate').val(payable.date);
                                $('#editDueDate').val(payable.due_date || '');
                                $('#editNotes').val(payable.notes || '');
                                
                                // Show modal
                                $('#editPayableModal').modal('show');
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Data hutang tidak ditemukan',
                                    icon: 'error',
                                    confirmButtonColor: '#dc3545'
                                });
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            Swal.fire({
                                title: 'Error',
                                text: 'Terjadi kesalahan saat memuat data',
                                icon: 'error',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    })
                    .fail(function() {
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal memuat data hutang',
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                    });
            });
        };

        // Load suppliers for edit modal
        function loadSuppliersForEdit() {
            return $.get('actions/supplier_actions.php?action=getAll')
                .done(function(response) {
                    try {
                        let suppliers;
                        if (typeof response === 'string') {
                            suppliers = JSON.parse(response);
                        } else {
                            suppliers = response;
                        }
                        
                        const select = $('#editSupplierId');
                        select.empty();
                        select.append('<option value="">Pilih Supplier</option>');
                        
                        if (Array.isArray(suppliers)) {
                            suppliers.forEach(supplier => {
                                select.append(`<option value="${supplier.id}">${supplier.name}</option>`);
                            });
                        }
                    } catch (e) {
                        console.error('Error loading suppliers:', e);
                    }
                })
                .fail(function() {
                    console.error('Failed to load suppliers');
                });
        }

        // Handle edit form submission
        $('#editPayableForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'update');
            
            $.ajax({
                url: 'actions/payable_actions.php?action=update',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    try {
                        let result;
                        if (typeof response === 'string') {
                            result = JSON.parse(response);
                        } else {
                            result = response;
                        }
                        
                        if (result.success) {
                            $('#editPayableModal').modal('hide');
                            Swal.fire({
                                title: 'Berhasil!',
                                text: result.message,
                                icon: 'success',
                                confirmButtonColor: '#28a745'
                            }).then(() => {
                                loadPayables(); // Reload data
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: result.message,
                                icon: 'error',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan sistem',
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat mengirim data',
                        icon: 'error',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        });

        window.deletePayable = function(id) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Yakin ingin menghapus hutang ini? Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-1"></i>Ya, Hapus',
                cancelButtonText: '<i class="fas fa-times me-1"></i>Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu sebentar',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.post('actions/payable_actions.php?action=delete', { id: id })
                        .done(function(response) {
                            const result = JSON.parse(response);
                            if (result.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: result.message,
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                    confirmButtonText: '<i class="fas fa-check me-1"></i>OK'
                                }).then(() => {
                                    loadPayables();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: result.message,
                                    icon: 'error',
                                    confirmButtonColor: '#dc3545',
                                    confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                                });
                            }
                        })
                        .fail(function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Terjadi kesalahan sistem',
                                icon: 'error',
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: '<i class="fas fa-times me-1"></i>OK'
                            });
                        });
                }
            });
        };

        // Print Payable Function
        window.printPayable = function(id) {
            console.log('Print payable called with ID:', id);
            
            $.get('actions/payable_actions.php?action=getById&id=' + id)
                .done(function(response) {
                    console.log('Response received:', response);
                    try {
                        let payable;
                        if (typeof response === 'string') {
                            payable = JSON.parse(response);
                        } else {
                            payable = response;
                        }
                        
                        console.log('Parsed payable:', payable);
                        
                        if (payable && payable.id) {
                            // Fill modal with payable data
                            $('#p-id').text(payable.id);
                            $('#p-date').text(formatDate(payable.date));
                            $('#p-supplier').text(payable.supplier_name || 'N/A');
                            $('#p-due-date').text(payable.due_date ? formatDate(payable.due_date) : 'Tidak ditentukan');
                            $('#p-amount').text(formatCurrency(payable.amount));
                            $('#p-notes').text(payable.notes || 'Tidak ada keterangan');
                            
                            // Format status
                            let statusText = '';
                            let statusColor = '';
                            switch(payable.status) {
                                case 'paid':
                                    statusText = 'Lunas';
                                    statusColor = '#28a745';
                                    break;
                                case 'pending':
                                    statusText = 'Belum Lunas';
                                    statusColor = '#ffc107';
                                    break;
                                case 'overdue':
                                    statusText = 'Jatuh Tempo';
                                    statusColor = '#dc3545';
                                    break;
                                default:
                                    statusText = payable.status;
                                    statusColor = '#6c757d';
                            }
                            $('#p-status').html(`<span style="color: ${statusColor}; font-weight: 600;">${statusText}</span>`);
                            
                            console.log('Modal data filled, showing modal');
                            // Show modal
                            $('#printPayableModal').modal('show');
                        } else {
                            console.error('No payable data found');
                            Swal.fire({
                                title: 'Error',
                                text: 'Data hutang tidak ditemukan',
                                icon: 'error',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e, 'Response:', response);
                        Swal.fire({
                            title: 'Error',
                            text: 'Terjadi kesalahan saat memuat data: ' + e.message,
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                })
                .fail(function(xhr, status, error) {
                    console.error('AJAX request failed:', status, error);
                    Swal.fire({
                        title: 'Error',
                        text: 'Gagal memuat data hutang: ' + error,
                        icon: 'error',
                        confirmButtonColor: '#dc3545'
                    });
                });
        };

        // Print Single Payable Function
        window.printSinglePayable = function() {
            var printContents = document.getElementById('payable-receipt').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            
            // Reload page after print to restore functionality
            setTimeout(function() {
                location.reload();
            }, 100);
        };

        // Helper functions
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('id-ID');
        }

        function showAlert(type, message) {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('#alertContainer').html(alertHtml);
            
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        }
    });
    </script>
