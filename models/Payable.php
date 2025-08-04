<?php
class Payable {
    private $conn;
    private $table = 'payables';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Create new payable record
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (supplier_id, purchase_id, amount, date, due_date, status, notes, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            $data['supplier_id'],
            $data['purchase_id'] ?? null,
            $data['amount'],
            $data['date'] ?? date('Y-m-d'),
            $data['due_date'] ?? null,
            $data['status'] ?? 'unpaid',
            $data['notes'] ?? ''
        ]);
    }

    // Get all payables
    public function getAll() {
        $sql = "SELECT p.*, s.name as supplier_name, pur.id as purchase_ref
                FROM {$this->table} p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                LEFT JOIN purchases pur ON p.purchase_id = pur.id
                ORDER BY p.date DESC, p.id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get payable by ID
    public function getById($id) {
        $sql = "SELECT p.*, s.name as supplier_name 
                FROM {$this->table} p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get payables by supplier
    public function getBySupplier($supplierId) {
        $sql = "SELECT p.*, s.name as supplier_name 
                FROM {$this->table} p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.supplier_id = ? 
                ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$supplierId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get unpaid payables
    public function getUnpaid() {
        $sql = "SELECT p.*, s.name as supplier_name 
                FROM {$this->table} p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.status = 'unpaid' 
                ORDER BY p.due_date ASC, p.created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get overdue payables
    public function getOverdue() {
        $sql = "SELECT p.*, s.name as supplier_name 
                FROM {$this->table} p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.status = 'unpaid' AND p.due_date < CURDATE() 
                ORDER BY p.due_date ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update payable status
    public function updateStatus($id, $status, $paidDate = null) {
        $sql = "UPDATE {$this->table} SET status = ?, payment_date = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$status, $paidDate, $id]);
    }

    // Mark as paid
    public function markAsPaid($id) {
        return $this->updateStatus($id, 'paid', date('Y-m-d H:i:s'));
    }

    // Get total unpaid amount
    public function getTotalUnpaid() {
        $sql = "SELECT SUM(amount) as total FROM {$this->table} WHERE status = 'unpaid'";
        $stmt = $this->conn->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // Get total unpaid by date
    public function getTotalUnpaidByDate($date) {
        $sql = "SELECT SUM(amount) as total FROM {$this->table} 
                WHERE status = 'unpaid' AND created_at <= ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$date . ' 23:59:59']);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // Get total paid by date range  
    public function getTotalPaidByDateRange($startDate, $endDate) {
        $sql = "SELECT SUM(amount) as total FROM {$this->table} 
                WHERE status = 'paid' AND payment_date BETWEEN ? AND ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$startDate, $endDate . ' 23:59:59']);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // Delete payable
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Update payable
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET 
                supplier_id = ?, 
                purchase_id = ?,
                amount = ?, 
                date = ?, 
                due_date = ?, 
                notes = ?, 
                updated_at = NOW() 
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            $data['supplier_id'],
            $data['purchase_id'] ?? null,
            $data['amount'],
            $data['date'],
            $data['due_date'],
            $data['notes'] ?? '',
            $id
        ]);
    }

    // Get payables summary by status
    public function getSummaryByStatus() {
        $sql = "SELECT 
                    status,
                    COUNT(*) as count,
                    SUM(amount) as total_amount
                FROM {$this->table} 
                GROUP BY status";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get aging report with detailed information
    public function getAgingReport() {
        $sql = "SELECT 
                    p.*,
                    s.name as supplier_name,
                    DATEDIFF(CURDATE(), p.due_date) as days_overdue,
                    CASE 
                        WHEN p.status = 'paid' THEN 'Lunas'
                        WHEN DATEDIFF(CURDATE(), p.due_date) <= 0 THEN 'Belum Jatuh Tempo'
                        WHEN DATEDIFF(CURDATE(), p.due_date) BETWEEN 1 AND 30 THEN '1-30 Hari'
                        WHEN DATEDIFF(CURDATE(), p.due_date) BETWEEN 31 AND 60 THEN '31-60 Hari'
                        WHEN DATEDIFF(CURDATE(), p.due_date) BETWEEN 61 AND 90 THEN '61-90 Hari'
                        ELSE 'Lebih dari 90 Hari'
                    END as aging_category
                FROM {$this->table} p
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                ORDER BY p.due_date ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
