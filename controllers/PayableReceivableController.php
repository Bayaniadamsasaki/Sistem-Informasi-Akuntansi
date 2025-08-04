<?php
require_once 'models/Payable.php';
require_once 'models/Receivable.php';
require_once 'models/Supplier.php';
require_once 'models/Customer.php';

class PayableReceivableController {
    private $payableModel;
    private $receivableModel;
    private $supplierModel;
    private $customerModel;

    public function __construct() {
        $this->payableModel = new Payable();
        $this->receivableModel = new Receivable();
        $this->supplierModel = new Supplier();
        $this->customerModel = new Customer();
    }

    // PAYABLES (Hutang) METHODS
    /**
     * Create a new payable
     * @param array $data Payable data
     * @return array Response array with success status and message
     */
    public function createPayable($data) {
        try {
            if ($this->payableModel->create($data)) {
                return [
                    'success' => true,
                    'message' => 'Hutang berhasil ditambahkan'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal menambahkan hutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get all payables with supplier information
     * @return array
     */
    public function getAllPayables() {
        return $this->payableModel->getAll();
    }

    /**
     * Get unpaid payables
     * @return array
     */
    public function getUnpaidPayables() {
        return $this->payableModel->getUnpaid();
    }

    /**
     * Get overdue payables
     * @return array
     */
    public function getOverduePayables() {
        return $this->payableModel->getOverdue();
    }

    /**
     * Mark a payable as paid
     * @param int $id Payable ID
     * @return array Response array with success status and message
     */
    public function payPayable($id) {
        try {
            if ($this->payableModel->markAsPaid($id)) {
                return [
                    'success' => true,
                    'message' => 'Hutang berhasil dibayar'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal membayar hutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    // RECEIVABLES (Piutang) METHODS
    /**
     * Create a new receivable
     * @param array $data Receivable data
     * @return array Response array with success status and message
     */
    public function createReceivable($data) {
        try {
            if ($this->receivableModel->create($data)) {
                return [
                    'success' => true,
                    'message' => 'Piutang berhasil ditambahkan'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal menambahkan piutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get all receivables with customer information
     * @return array
     */
    public function getAllReceivables() {
        return $this->receivableModel->getAll();
    }

    /**
     * Get unpaid receivables
     * @return array
     */
    public function getUnpaidReceivables() {
        return $this->receivableModel->getUnpaid();
    }

    /**
     * Get overdue receivables
     * @return array
     */
    public function getOverdueReceivables() {
        return $this->receivableModel->getOverdue();
    }

    /**
     * Receive payment for a receivable
     * @param int $id Receivable ID
     * @return array Response array with success status and message
     */
    public function receivePayment($id) {
        try {
            if ($this->receivableModel->markAsPaid($id)) {
                return [
                    'success' => true,
                    'message' => 'Pembayaran piutang berhasil diterima'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal menerima pembayaran piutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    // DASHBOARD SUMMARY
    /**
     * Get dashboard summary for payables and receivables
     * @return array
     */
    public function getDashboardSummary() {
        $totalPayables = $this->payableModel->getTotalUnpaid();
        $totalReceivables = $this->receivableModel->getTotalUnpaid();
        $overduePayables = count($this->payableModel->getOverdue());
        $overdueReceivables = count($this->receivableModel->getOverdue());

        return [
            'payables' => [
                'total' => $totalPayables,
                'overdue_count' => $overduePayables
            ],
            'receivables' => [
                'total' => $totalReceivables,
                'overdue_count' => $overdueReceivables
            ],
            'net_position' => $totalReceivables - $totalPayables
        ];
    }

    // AGING REPORTS
    /**
     * Get payables aging report
     * @return array
     */
    public function getPayablesAgingReport() {
        return $this->payableModel->getAgingReport();
    }

    /**
     * Get receivables aging report
     * @return array
     */
    public function getReceivablesAgingReport() {
        return $this->receivableModel->getAgingReport();
    }

    // COMBINED REPORT
    /**
     * Get combined report with payables, receivables, and summary
     * @return array
     */
    public function getCombinedReport() {
        $payables = $this->getAllPayables();
        $receivables = $this->getAllReceivables();
        $summary = $this->getDashboardSummary();

        return [
            'payables' => $payables,
            'receivables' => $receivables,
            'summary' => $summary,
            'payables_aging' => $this->getPayablesAgingReport(),
            'receivables_aging' => $this->getReceivablesAgingReport()
        ];
    }

    // HELPER METHODS
    /**
     * Get all suppliers
     * @return array
     */
    public function getAllSuppliers() {
        return $this->supplierModel->getAll();
    }

    /**
     * Get all customers
     * @return array
     */
    public function getAllCustomers() {
        return $this->customerModel->getAll();
    }

    public function deletePayable($id) {
        try {
            if ($this->payableModel->delete($id)) {
                return [
                    'success' => true,
                    'message' => 'Hutang berhasil dihapus'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal menghapus hutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    public function deleteReceivable($id) {
        try {
            if ($this->receivableModel->delete($id)) {
                return [
                    'success' => true,
                    'message' => 'Piutang berhasil dihapus'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal menghapus piutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    // UPDATE METHODS
    public function updatePayable($id, $data) {
        try {
            if ($this->payableModel->update($id, $data)) {
                return [
                    'success' => true,
                    'message' => 'Hutang berhasil diupdate'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupdate hutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    public function updateReceivable($id, $data) {
        try {
            if ($this->receivableModel->update($id, $data)) {
                return [
                    'success' => true,
                    'message' => 'Piutang berhasil diupdate'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupdate piutang'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
?>
