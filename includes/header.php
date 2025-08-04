<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akuntansi - Toko Sembako Supri</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    
    <!-- DataTables Buttons CSS -->
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" rel="stylesheet">
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    
    <!-- DataTables Buttons JS -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #4ecdc4 0%, #44a08d 50%, #396e6e 100%) !important;
            border-radius: 0 20px 20px 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .nav-link {
            color: #e2e8f0 !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px !important;
            margin: 0.2rem 1rem;
            padding: 0.8rem 1.2rem !important;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link:hover {
            color: #fff !important;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.08)) !important;
            transform: translateX(8px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .nav-link.active {
            color: #fff !important;
            background: linear-gradient(45deg, #81c784, #a8e6cf) !important;
            box-shadow: 0 10px 30px rgba(129, 199, 132, 0.3);
            transform: translateX(4px);
        }
        
        .nav-link i {
            margin-right: 0.75rem;
            width: 1.2rem;
            font-size: 1.1rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }
        
        /* Enhanced Dropdown Styles */
        .dropdown-content {
            display: none;
            background: linear-gradient(135deg, rgba(57, 110, 110, 0.95) 0%, rgba(68, 160, 141, 0.9) 100%);
            border-radius: 12px;
            margin: 0.5rem 1rem;
            padding: 0.5rem 0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideDown 0.3s ease-out;
            transform-origin: top;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px) scaleY(0.8);
            }
            to {
                opacity: 1;
                transform: translateY(0) scaleY(1);
            }
        }
        
        .dropdown-content a {
            color: #e2e8f0 !important;
            padding: 0.6rem 1.2rem;
            text-decoration: none;
            display: block;
            border-radius: 8px;
            margin: 0.2rem 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .dropdown-content a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.4s;
        }
        
        .dropdown-content a:hover::before {
            left: 100%;
        }
        
        .dropdown-content a:hover {
            background: linear-gradient(45deg, rgba(168, 230, 207, 0.2), rgba(129, 199, 132, 0.1)) !important;
            color: #fff !important;
            transform: translateX(6px) scale(1.02);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .dropdown-content a.active {
            background: linear-gradient(45deg, #a8e6cf, #81c784) !important;
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(168, 230, 207, 0.3);
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .dropdown:hover > .nav-link {
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.08)) !important;
            transform: translateX(6px) scale(1.01);
        }
        
        /* Enhanced Logo/Title */
        .sidebar h5 {
            background: linear-gradient(45deg, #fff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            padding: 1rem;
        }
        
        /* Enhanced Separator */
        hr {
            border-color: rgba(255, 255, 255, 0.2) !important;
            margin: 1.5rem 1rem !important;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        /* Logout Button Special Style */
        .nav-link[href="logout.php"]:hover {
            background: linear-gradient(45deg, rgba(229, 115, 115, 0.2), rgba(240, 98, 146, 0.1)) !important;
            color: #ffcccb !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="text-white">Toko Sembako Supri</h5>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'products' ? 'active' : '' ?>" href="index.php?page=products">
                                <i class="fas fa-box me-2"></i>
                                Produk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'sales' ? 'active' : '' ?>" href="index.php?page=sales">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Penjualan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'purchases' ? 'active' : '' ?>" href="index.php?page=purchases">
                                <i class="fas fa-truck me-2"></i>
                                Pembelian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'receivables' ? 'active' : '' ?>" href="index.php?page=receivables">
                                <i class="fas fa-money-bill-wave me-2"></i>
                                Piutang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'hutang' ? 'active' : '' ?>" href="index.php?page=hutang">
                                <i class="fas fa-credit-card me-2"></i>
                                Hutang Supplier
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?= $page == 'reports' ? 'active' : '' ?>" href="index.php?page=reports">
                                <i class="fas fa-chart-bar me-2"></i>
                                Laporan
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white <?= in_array($page, ['profit_analysis','balance_sheet']) ? 'active' : '' ?>" href="#">
                                <i class="fas fa-chart-line me-2"></i>
                                Analisis Keuangan
                            </a>
                            <div class="dropdown-content">
                                <a href="index.php?page=profit_analysis" class="<?= $page == 'profit_analysis' ? 'active' : '' ?>">
                                    <i class="fas fa-coins me-2"></i>Analisis Laba Bersih
                                </a>
                                <a href="index.php?page=balance_sheet" class="<?= $page == 'balance_sheet' ? 'active' : '' ?>">
                                    <i class="fas fa-balance-scale me-2"></i>Neraca (Balance Sheet)
                                </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white <?= in_array($page, ['journals','ledgers']) ? 'active' : '' ?>" href="#">
                                <i class="fas fa-book me-2"></i>
                                Akuntan
                            </a>
                            <div class="dropdown-content">
                                <a href="index.php?page=journals" class="<?= $page == 'journals' ? 'active' : '' ?>">
                                    <i class="fas fa-file-invoice me-2"></i>Jurnal Umum
                                </a>
                                <a href="index.php?page=ledgers" class="<?= $page == 'ledgers' ? 'active' : '' ?>">
                                    <i class="fas fa-book-open me-2"></i>Buku Besar
                                </a>
                            </div>
                        </li>
                    </ul>
                    
                    <hr class="text-white">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <?php
                        switch ($page) {
                            case 'dashboard':
                                echo 'Dashboard';
                                break;
                            case 'products':
                                echo 'Manajemen Produk';
                                break;
                            case 'sales':
                                echo 'Transaksi Penjualan';
                                break;
                            case 'purchases':
                                echo 'Transaksi Pembelian';
                                break;
                            case 'receivables':
                                echo 'Manajemen Piutang';
                                break;
                            case 'hutang':
                                echo 'Manajemen Hutang Supplier';
                                break;
                            case 'reports':
                                echo 'Laporan Keuangan';
                                break;
                            case 'journals':
                                echo 'Jurnal Umum';
                                break;
                            case 'ledgers':
                                echo 'Buku Besar';
                                break;
                            default:
                                echo 'Dashboard';
                                break;
                        }
                        ?>
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-user me-1"></i> <?= $_SESSION['username'] ?? 'User' ?>
                            </span>
                        </div>
                    </div>
                </div>

<!-- Modal Konfirmasi Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">
                    <i class="fas fa-sign-out-alt me-2 text-warning"></i>
                    Konfirmasi Logout
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning mb-3" style="font-size: 3rem;"></i>
                    <h6 class="mb-3">Apakah Anda yakin ingin keluar?</h6>
                    <p class="text-muted">Anda akan dikembalikan ke halaman login dan perlu memasukkan kredensial lagi untuk mengakses sistem.</p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </button>
                <a href="logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Ya, Logout
                </a>
            </div>
        </div>
    </div>
</div>
