<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hutang Piutang - Toko Supri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .nav-tabs .nav-link.active {
            background-color: #495057;
            color: white;
            border-color: #495057;
        }
        .badge-overdue {
            background-color: #dc3545;
        }
        .badge-due-soon {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-current {
            background-color: #28a745;
        }
        .summary-card {
            border-left: 4px solid;
            margin-bottom: 20px;
        }
        .summary-payables {
            border-left-color: #dc3545;
        }
        .summary-receivables {
            border-left-color: #28a745;
        }
        .summary-net {
            border-left-color: #007bff;
        }
        .aging-table th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Manajemen Hutang Piutang</h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card summary-card summary-payables">
                                    <div class="card-body">
                                        <h5 class="card-title text-danger">
                                            <i class="fas fa-money-bill-wave me-2"></i>Total Hutang
                                        </h5>
                                        <h3 class="text-danger" id="totalPayables">Rp 0</h3>
                                        <small class="text-muted">
                                            <span id="overduePayablesCount">0</span> hutang jatuh tempo
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card summary-card summary-receivables">
                                    <div class="card-body">
                                        <h5 class="card-title text-success">
                                            <i class="fas fa-coins me-2"></i>Total Piutang
                                        </h5>
                                        <h3 class="text-success" id="totalReceivables">Rp 0</h3>
                                        <small class="text-muted">
                                            <span id="overdueReceivablesCount">0</span> piutang jatuh tempo
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card summary-card summary-net">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            <i class="fas fa-balance-scale me-2"></i>Posisi Bersih
                                        </h5>
                                        <h3 id="netPosition">Rp 0</h3>
                                        <small class="text-muted">Piutang - Hutang</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Tabs -->
                        <ul class="nav nav-tabs mb-4" id="mainTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="hutang-tab" data-bs-toggle="tab" data-bs-target="#hutang" type="button" role="tab">
                                    <i class="fas fa-money-bill-wave me-2"></i>Hutang Supplier
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="piutang-tab" data-bs-toggle="tab" data-bs-target="#piutang" type="button" role="tab">
                                    <i class="fas fa-coins me-2"></i>Piutang Pelanggan
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="aging-tab" data-bs-toggle="tab" data-bs-target="#aging" type="button" role="tab">
                                    <i class="fas fa-chart-bar me-2"></i>Laporan Aging
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="mainTabContent">
                            
                            <!-- HUTANG TAB -->
                            <div class="tab-pane fade show active" id="hutang" role="tabpanel">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <h5>Daftar Hutang Supplier</h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPayableModal">
                                            <i class="fas fa-plus me-2"></i>Tambah Hutang
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped" id="payablesTable">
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

                            <!-- PIUTANG TAB -->
                            <div class="tab-pane fade" id="piutang" role="tabpanel">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <h5>Daftar Piutang Pelanggan</h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addReceivableModal">
                                            <i class="fas fa-plus me-2"></i>Tambah Piutang
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped" id="receivablesTable">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Pelanggan</th>
                                                <th>Jumlah</th>
                                                <th>Jatuh Tempo</th>
                                                <th>Status</th>
                                                <th>Keterangan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="receivablesTableBody">
                                            <!-- Data will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- AGING REPORT TAB -->
                            <div class="tab-pane fade" id="aging" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Aging Hutang Supplier</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm aging-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Kategori</th>
                                                                <th>Jumlah</th>
                                                                <th>Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="payablesAgingBody">
                                                            <!-- Data will be loaded here -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Aging Piutang Pelanggan</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm aging-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Kategori</th>
                                                                <th>Jumlah</th>
                                                                <th>Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="receivablesAgingBody">
                                                            <!-- Data will be loaded here -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Payable Modal -->
    <div class="modal fade" id="addPayableModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Hutang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addPayableForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="payableSupplier" class="form-label">Supplier</label>
                            <select class="form-select" id="payableSupplier" name="supplier_id" required>
                                <option value="">Pilih Supplier</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="payableAmount" class="form-label">Jumlah Hutang</label>
                            <input type="number" class="form-control" id="payableAmount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="payableDate" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="payableDate" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="payableDueDate" class="form-label">Jatuh Tempo</label>
                            <input type="date" class="form-control" id="payableDueDate" name="due_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="payableNotes" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="payableNotes" name="notes" rows="3"></textarea>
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

    <!-- Add Receivable Modal -->
    <div class="modal fade" id="addReceivableModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Piutang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addReceivableForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="receivableCustomer" class="form-label">Pelanggan</label>
                            <select class="form-select" id="receivableCustomer" name="customer_id" required>
                                <option value="">Pilih Pelanggan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="receivableAmount" class="form-label">Jumlah Piutang</label>
                            <input type="number" class="form-control" id="receivableAmount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="receivableDate" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="receivableDate" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="receivableDueDate" class="form-label">Jatuh Tempo</label>
                            <input type="date" class="form-control" id="receivableDueDate" name="due_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="receivableNotes" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="receivableNotes" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function() {
        // Initialize DataTables
        const payablesTable = $('#payablesTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
            },
            order: [[3, 'asc']] // Sort by due date
        });

        const receivablesTable = $('#receivablesTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
            },
            order: [[3, 'asc']] // Sort by due date
        });

        // Initialize Select2
        $('#payableSupplier, #receivableCustomer').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        // Load initial data
        loadDashboardData();
        loadSuppliers();
        loadCustomers();

        // Form submissions
        $('#addPayableForm').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize() + '&status=unpaid';
            
            $.post('actions/payable_actions.php?action=create', formData)
                .done(function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $('#addPayableModal').modal('hide');
                        loadDashboardData();
                        showAlert('success', result.message);
                        document.getElementById('addPayableForm').reset();
                    } else {
                        showAlert('danger', result.message);
                    }
                })
                .fail(function() {
                    showAlert('danger', 'Terjadi kesalahan sistem');
                });
        });

        $('#addReceivableForm').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize() + '&status=unpaid';
            
            $.post('actions/receivable_actions.php?action=create', formData)
                .done(function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $('#addReceivableModal').modal('hide');
                        loadDashboardData();
                        showAlert('success', result.message);
                        document.getElementById('addReceivableForm').reset();
                    } else {
                        showAlert('danger', result.message);
                    }
                })
                .fail(function() {
                    showAlert('danger', 'Terjadi kesalahan sistem');
                });
        });

        // Functions
        function loadDashboardData() {
            $.get('actions/payable_receivable_actions.php?action=dashboard')
                .done(function(response) {
                    const data = JSON.parse(response);
                    updateSummaryCards(data.summary);
                    loadPayablesTable(data.payables);
                    loadReceivablesTable(data.receivables);
                    loadAgingReports(data.payables_aging, data.receivables_aging);
                });
        }

        function updateSummaryCards(summary) {
            $('#totalPayables').text(formatCurrency(summary.payables.total));
            $('#overduePayablesCount').text(summary.payables.overdue_count);
            $('#totalReceivables').text(formatCurrency(summary.receivables.total));
            $('#overdueReceivablesCount').text(summary.receivables.overdue_count);
            
            const netPosition = summary.net_position;
            const netElement = $('#netPosition');
            netElement.text(formatCurrency(Math.abs(netPosition)));
            
            if (netPosition > 0) {
                netElement.removeClass('text-danger').addClass('text-success');
            } else if (netPosition < 0) {
                netElement.removeClass('text-success').addClass('text-danger');
            } else {
                netElement.removeClass('text-success text-danger').addClass('text-muted');
            }
        }

        function loadPayablesTable(payables) {
            payablesTable.clear();
            payables.forEach(function(item) {
                const statusBadge = getStatusBadge(item.status, item.due_date);
                const actions = getPayableActions(item);
                
                payablesTable.row.add([
                    formatDate(item.date),
                    item.supplier_name,
                    formatCurrency(item.amount),
                    formatDate(item.due_date),
                    statusBadge,
                    item.notes || '-',
                    actions
                ]);
            });
            payablesTable.draw();
        }

        function loadReceivablesTable(receivables) {
            receivablesTable.clear();
            receivables.forEach(function(item) {
                const statusBadge = getStatusBadge(item.status, item.due_date);
                const actions = getReceivableActions(item);
                
                receivablesTable.row.add([
                    formatDate(item.date),
                    item.customer_name,
                    formatCurrency(item.amount),
                    formatDate(item.due_date),
                    statusBadge,
                    item.notes || '-',
                    actions
                ]);
            });
            receivablesTable.draw();
        }

        function loadAgingReports(payablesAging, receivablesAging) {
            // Load payables aging
            const payablesAgingBody = $('#payablesAgingBody');
            payablesAgingBody.empty();
            const payablesAgingSummary = summarizeAging(payablesAging);
            Object.keys(payablesAgingSummary).forEach(function(category) {
                const data = payablesAgingSummary[category];
                payablesAgingBody.append(`
                    <tr>
                        <td>${category}</td>
                        <td>${data.count}</td>
                        <td>${formatCurrency(data.total)}</td>
                    </tr>
                `);
            });

            // Load receivables aging
            const receivablesAgingBody = $('#receivablesAgingBody');
            receivablesAgingBody.empty();
            const receivablesAgingSummary = summarizeAging(receivablesAging);
            Object.keys(receivablesAgingSummary).forEach(function(category) {
                const data = receivablesAgingSummary[category];
                receivablesAgingBody.append(`
                    <tr>
                        <td>${category}</td>
                        <td>${data.count}</td>
                        <td>${formatCurrency(data.total)}</td>
                    </tr>
                `);
            });
        }

        function summarizeAging(agingData) {
            const summary = {};
            agingData.forEach(function(item) {
                const category = item.aging_category;
                if (!summary[category]) {
                    summary[category] = { count: 0, total: 0 };
                }
                summary[category].count++;
                summary[category].total += parseFloat(item.amount);
            });
            return summary;
        }

        function loadSuppliers() {
            $.get('actions/supplier_actions.php?action=getAll')
                .done(function(response) {
                    const suppliers = JSON.parse(response);
                    const select = $('#payableSupplier');
                    select.empty().append('<option value="">Pilih Supplier</option>');
                    suppliers.forEach(function(supplier) {
                        select.append(`<option value="${supplier.id}">${supplier.name}</option>`);
                    });
                });
        }

        function loadCustomers() {
            $.get('actions/customer_actions.php?action=getAll')
                .done(function(response) {
                    const customers = JSON.parse(response);
                    const select = $('#receivableCustomer');
                    select.empty().append('<option value="">Pilih Pelanggan</option>');
                    customers.forEach(function(customer) {
                        select.append(`<option value="${customer.id}">${customer.name}</option>`);
                    });
                });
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
            let actions = '<div class="btn-group btn-group-sm">';
            
            if (item.status !== 'paid') {
                actions += `<button class="btn btn-success btn-sm" onclick="markPayableAsPaid(${item.id})" title="Bayar">
                    <i class="fas fa-check"></i>
                </button>`;
            }
            
            actions += `<button class="btn btn-warning btn-sm" onclick="editPayable(${item.id})" title="Edit">
                <i class="fas fa-edit"></i>
            </button>`;
            
            actions += `<button class="btn btn-danger btn-sm" onclick="deletePayable(${item.id})" title="Hapus">
                <i class="fas fa-trash"></i>
            </button>`;
            
            actions += '</div>';
            return actions;
        }

        function getReceivableActions(item) {
            let actions = '<div class="btn-group btn-group-sm">';
            
            if (item.status !== 'paid') {
                actions += `<button class="btn btn-success btn-sm" onclick="markReceivableAsPaid(${item.id})" title="Terima Pembayaran">
                    <i class="fas fa-check"></i>
                </button>`;
            }
            
            actions += `<button class="btn btn-warning btn-sm" onclick="editReceivable(${item.id})" title="Edit">
                <i class="fas fa-edit"></i>
            </button>`;
            
            actions += `<button class="btn btn-danger btn-sm" onclick="deleteReceivable(${item.id})" title="Hapus">
                <i class="fas fa-trash"></i>
            </button>`;
            
            actions += '</div>';
            return actions;
        }

        // Global functions for button actions
        window.markPayableAsPaid = function(id) {
            if (confirm('Tandai hutang ini sebagai sudah dibayar?')) {
                $.post('actions/payable_actions.php?action=markAsPaid', { id: id })
                    .done(function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            loadDashboardData();
                            showAlert('success', result.message);
                        } else {
                            showAlert('danger', result.message);
                        }
                    });
            }
        };

        window.markReceivableAsPaid = function(id) {
            if (confirm('Tandai piutang ini sebagai sudah dibayar?')) {
                $.post('actions/receivable_actions.php?action=markAsPaid', { id: id })
                    .done(function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            loadDashboardData();
                            showAlert('success', result.message);
                        } else {
                            showAlert('danger', result.message);
                        }
                    });
            }
        };

        window.deletePayable = function(id) {
            if (confirm('Yakin ingin menghapus hutang ini?')) {
                $.post('actions/payable_actions.php?action=delete', { id: id })
                    .done(function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            loadDashboardData();
                            showAlert('success', result.message);
                        } else {
                            showAlert('danger', result.message);
                        }
                    });
            }
        };

        window.deleteReceivable = function(id) {
            if (confirm('Yakin ingin menghapus piutang ini?')) {
                $.post('actions/receivable_actions.php?action=delete', { id: id })
                    .done(function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            loadDashboardData();
                            showAlert('success', result.message);
                        } else {
                            showAlert('danger', result.message);
                        }
                    });
            }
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
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('.container-fluid').prepend(alertHtml);
            
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        }
    });
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
