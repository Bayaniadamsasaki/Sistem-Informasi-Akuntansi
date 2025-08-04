<?php
require_once 'models/Sale.php';
require_once 'models/Purchase.php';
require_once 'models/Product.php';
require_once 'models/Receivable.php';
require_once 'models/Customer.php';

class ReportController {
    private $conn;
    private $salesModel;
    private $purchaseModel;
    private $productModel;
    private $customerModel;
    private $receivable;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->salesModel = new Sale();
        $this->purchaseModel = new Purchase();
        $this->productModel = new Product();
        $this->customerModel = new Customer();
        $this->receivable = new Receivable();
    }
    
    public function getTodaySalesTotal() {
        $today = date('Y-m-d');
        $sales = $this->salesModel->getByDateRange($today . ' 00:00:00', $today . ' 23:59:59');
        return array_sum(array_column($sales, 'total'));
    }
    
    public function getTodayPurchasesTotal() {
        $today = date('Y-m-d');
        $purchases = $this->purchaseModel->getByDateRange($today . ' 00:00:00', $today . ' 23:59:59');
        return array_sum(array_column($purchases, 'total'));
    }
    
    public function getTotalProducts() {
        $products = $this->productModel->getAll();
        return count($products);
    }
    
    public function getTotalCustomers() {
        $customers = $this->customerModel->getAll();
        return count($customers);
    }
    
    public function getMonthlySalesReport($startDate, $endDate) {
        $sales = $this->salesModel->getByDateRange($startDate, $endDate);
        $monthlyData = [];
        
        foreach ($sales as $sale) {
            $month = date('M Y', strtotime($sale['date']));
            if (!isset($monthlyData[$month])) {
                $monthlyData[$month] = 0;
            }
            $monthlyData[$month] += $sale['total'];
        }
        
        $result = [];
        foreach ($monthlyData as $month => $total) {
            $result[] = [
                'month' => $month,
                'total' => $total
            ];
        }
        
        return $result;
    }
    
    public function getLowStockProducts() {
        $products = $this->productModel->getAll();
        return array_filter($products, function($product) {
            return $product['stock'] <= 5;
        });
    }
    
    public function getRecentSales($limit = 5) {
        $sales = $this->salesModel->getByDateRange(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'));
        return array_slice($sales, 0, $limit);
    }
    
    public function getRecentPurchases($limit = 5) {
        $purchases = $this->purchaseModel->getByDateRange(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'));
        return array_slice($purchases, 0, $limit);
    }
    
    public function getSalesReport($startDate, $endDate) {
        try {
            return $this->salesModel->getByDateRange($startDate, $endDate);
        } catch (Exception $e) {
            error_log("Error getting sales report: " . $e->getMessage());
            return [];
        }
    }
    
    public function getPurchasesReport($startDate, $endDate) {
        try {
            return $this->purchaseModel->getByDateRange($startDate, $endDate);
        } catch (Exception $e) {
            error_log("Error getting purchases report: " . $e->getMessage());
            return [];
        }
    }
    
    public function getInventoryReport() {
        return $this->productModel->getAll();
    }
    
    public function getReceivablesReport() {
        return $this->receivable->getAll();
    }
    
    /**
     * Generate profit and loss report for given date range
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getProfitLossReport($startDate, $endDate) {
        try {
            
            $sales = $this->salesModel->getTotalByDateRange($startDate, $endDate) ?? 0;
            
            
            $purchases = $this->purchaseModel->getTotalByDateRange($startDate, $endDate) ?? 0;
            
            
            $beginningInventory = $this->productModel->getTotalInventoryValue($startDate) ?? 0;
            
            
            $endingInventory = $this->productModel->getTotalInventoryValue($endDate) ?? 0;
            
            
            $cogs = ($beginningInventory + $purchases) - $endingInventory;
            
            
            $grossProfit = $sales - $cogs;
            
            
            $operationalCost = 0; 
            
            $netProfit = $grossProfit - $operationalCost;
            
            return [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_sales' => $sales,
                'total_purchases' => $purchases,
                'beginning_inventory' => $beginningInventory,
                'ending_inventory' => $endingInventory,
                'cogs' => $cogs,
                'gross_profit' => $grossProfit,
                'operational_cost' => $operationalCost,
                'net_profit' => $netProfit
            ];
        } catch (Exception $e) {
            error_log("Error in getProfitLossReport: " . $e->getMessage());
            return [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_sales' => 0,
                'total_purchases' => 0,
                'beginning_inventory' => 0,
                'ending_inventory' => 0,
                'cogs' => 0,
                'gross_profit' => 0,
                'operational_cost' => 0,
                'net_profit' => 0
            ];
        }
    }
    
    public function getCashFlowReport($startDate, $endDate) {
        $salesCash = $this->salesModel->getTotalCashByDateRange($startDate, $endDate);
        $purchasesCash = $this->purchaseModel->getTotalCashByDateRange($startDate, $endDate);
        $receivablesPaid = $this->receivable->getTotalPaidByDateRange($startDate, $endDate);
        
        $cashIn = $salesCash + $receivablesPaid;
        $cashOut = $purchasesCash;
        
        $netCashFlow = $cashIn - $cashOut;
        
        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'cash_in' => [
                'sales' => $salesCash,
                'receivables_paid' => $receivablesPaid,
                'total' => $cashIn
            ],
            'cash_out' => [
                'purchases' => $purchasesCash,
                'total' => $cashOut
            ],
            'net_cash_flow' => $netCashFlow
        ];
    }
    
    public function getMonthlyNetProfitReport($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $monthlyData = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $startDate = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
            $endDate = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . date('t', strtotime($startDate));
            
            $profitLoss = $this->getProfitLossReport($startDate, $endDate);
            
            $monthlyData[] = [
                'month' => date('M', strtotime($startDate)),
                'month_number' => $month,
                'net_profit' => $profitLoss['net_profit'],
                'gross_profit' => $profitLoss['gross_profit'],
                'sales' => $profitLoss['total_sales'],
                'purchases' => $profitLoss['total_purchases']
            ];
        }
        
        return $monthlyData;
    }
    
    /**
     * Calculate profit margin from profit loss report
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getProfitMargin($startDate, $endDate) {
        $profitLoss = $this->getProfitLossReport($startDate, $endDate);
        
        if ($profitLoss['total_sales'] > 0) {
            $grossMargin = ($profitLoss['gross_profit'] / $profitLoss['total_sales']) * 100;
            $netMargin = ($profitLoss['net_profit'] / $profitLoss['total_sales']) * 100;
        } else {
            $grossMargin = 0;
            $netMargin = 0;
        }
        
        return [
            'gross_margin' => $grossMargin,
            'net_margin' => $netMargin,
            'gross_profit' => $profitLoss['gross_profit'],
            'net_profit' => $profitLoss['net_profit'],
            'total_sales' => $profitLoss['total_sales']
        ];
    }
    
    /**
     * Generate balance sheet report for given date
     * @param string|null $date
     * @return array
     */
    public function getBalanceSheet($date = null) {
        if (!$date) {
            $date = date('Y-m-d');
        }
        
        try {
            // ASET
            // Kas dan Setara Kas (dari penjualan cash dikurangi pembelian cash)
            $cashSales = $this->salesModel->getTotalCashByDateRange('2020-01-01', $date . ' 23:59:59') ?? 0;
            $cashPurchases = $this->purchaseModel->getTotalCashByDateRange('2020-01-01', $date . ' 23:59:59') ?? 0;
            $kas = $cashSales - $cashPurchases;
            
            // Piutang Usaha
            $piutangUsaha = $this->receivable->getTotalUnpaidByDate($date) ?? 0;
            
            // Persediaan Barang
            $persediaan = $this->productModel->getTotalInventoryValue($date) ?? 0;
            
            // Total Aset Lancar
            $totalAsetLancar = $kas + $piutangUsaha + $persediaan;
            
            // Aset Tetap (untuk toko kecil, bisa diasumsikan atau diinput manual)
            $asetTetap = 50000000; // Contoh: peralatan toko, etalase, dll (bisa dikonfigurasi)
            
            // Total Aset
            $totalAset = $totalAsetLancar + $asetTetap;
            
            // KEWAJIBAN
            // Hutang Usaha (pembelian yang belum dibayar)
            $hutangUsaha = $this->getUnpaidPurchases($date) ?? 0;
            
            // Hutang Jangka Pendek Lainnya
            $hutangLainnya = 0; // Bisa ditambahkan sesuai kebutuhan
            
            // Total Kewajiban
            $totalKewajiban = $hutangUsaha + $hutangLainnya;
            
            // MODAL
            // Modal Awal (bisa dikonfigurasi)
            $modalAwal = 100000000; // Modal awal usaha
            
            // Laba Ditahan (akumulasi laba bersih dari awal)
            $labaDitahan = $this->getAccumulatedNetProfit($date) ?? 0;
            
            // Total Modal
            $totalModal = $modalAwal + $labaDitahan;
            
            // Verifikasi Keseimbangan
            $selisih = $totalAset - ($totalKewajiban + $totalModal);
            
            return [
                'date' => $date,
                'aset' => [
                    'aset_lancar' => [
                        'kas' => $kas,
                        'piutang_usaha' => $piutangUsaha,
                        'persediaan' => $persediaan,
                        'total' => $totalAsetLancar
                    ],
                    'aset_tetap' => $asetTetap,
                    'total_aset' => $totalAset
                ],
                'kewajiban' => [
                    'hutang_usaha' => $hutangUsaha,
                    'hutang_lainnya' => $hutangLainnya,
                    'total_kewajiban' => $totalKewajiban
                ],
                'modal' => [
                    'modal_awal' => $modalAwal,
                    'laba_ditahan' => $labaDitahan,
                    'total_modal' => $totalModal
                ],
                'keseimbangan' => [
                    'total_pasiva' => $totalKewajiban + $totalModal,
                    'selisih' => $selisih,
                    'seimbang' => abs($selisih) < 1000 // Toleransi Rp 1.000 untuk pembulatan
                ]
            ];
        } catch (Exception $e) {
            error_log("Error in getBalanceSheet: " . $e->getMessage());
            return $this->getEmptyBalanceSheet($date);
        }
    }
    
    private function getUnpaidPurchases($date) {
        try {
            // Asumsi: pembelian yang belum dibayar (bisa dikembangkan dengan tabel payment_status)
            // Untuk sederhananya, anggap 20% dari total pembelian bulan terakhir belum dibayar
            $lastMonthStart = date('Y-m-01', strtotime($date . ' -1 month'));
            $totalPurchases = $this->purchaseModel->getTotalByDateRange($lastMonthStart, $date) ?? 0;
            return $totalPurchases * 0.2; // 20% hutang
        } catch (Exception $e) {
            return 0;
        }
    }
    
    private function getAccumulatedNetProfit($date) {
        try {
            // Hitung akumulasi laba bersih dari awal tahun
            $yearStart = date('Y-01-01', strtotime($date));
            $profitLoss = $this->getProfitLossReport($yearStart, $date);
            return $profitLoss['net_profit'] ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    private function getEmptyBalanceSheet($date) {
        return [
            'date' => $date,
            'aset' => [
                'aset_lancar' => [
                    'kas' => 0,
                    'piutang_usaha' => 0,
                    'persediaan' => 0,
                    'total' => 0
                ],
                'aset_tetap' => 0,
                'total_aset' => 0
            ],
            'kewajiban' => [
                'hutang_usaha' => 0,
                'hutang_lainnya' => 0,
                'total_kewajiban' => 0
            ],
            'modal' => [
                'modal_awal' => 0,
                'laba_ditahan' => 0,
                'total_modal' => 0
            ],
            'keseimbangan' => [
                'total_pasiva' => 0,
                'selisih' => 0,
                'seimbang' => true
            ]
        ];
    }
    
    public function getFinancialRatios($date = null) {
        $balanceSheet = $this->getBalanceSheet($date);
        
        // Current Ratio (Aset Lancar / Kewajiban Lancar)
        $currentRatio = $balanceSheet['kewajiban']['total_kewajiban'] > 0 ? 
            $balanceSheet['aset']['aset_lancar']['total'] / $balanceSheet['kewajiban']['total_kewajiban'] : 0;
        
        // Debt to Equity Ratio
        $debtToEquity = $balanceSheet['modal']['total_modal'] > 0 ? 
            $balanceSheet['kewajiban']['total_kewajiban'] / $balanceSheet['modal']['total_modal'] : 0;
        
        // Return on Assets (ROA)
        $yearStart = date('Y-01-01', strtotime($date ?: date('Y-m-d')));
        $profitLoss = $this->getProfitLossReport($yearStart, $date ?: date('Y-m-d'));
        $roa = $balanceSheet['aset']['total_aset'] > 0 ? 
            ($profitLoss['net_profit'] / $balanceSheet['aset']['total_aset']) * 100 : 0;
        
        // Return on Equity (ROE)
        $roe = $balanceSheet['modal']['total_modal'] > 0 ? 
            ($profitLoss['net_profit'] / $balanceSheet['modal']['total_modal']) * 100 : 0;
        
        return [
            'current_ratio' => $currentRatio,
            'debt_to_equity' => $debtToEquity,
            'roa' => $roa,
            'roe' => $roe,
            'net_profit' => $profitLoss['net_profit']
        ];
    }
}
?>
