<?php
// Use absolute path to ensure file loading works
$base_path = dirname(__DIR__);
require_once $base_path . '/config/database.php';
require_once $base_path . '/models/Payable.php';

header('Content-Type: application/json');

try {
    $payable = new Payable();
    $action = $_GET['action'] ?? '';

    switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'supplier_id' => $_POST['supplier_id'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'due_date' => $_POST['due_date'],
                'status' => $_POST['status'] ?? 'unpaid',
                'notes' => $_POST['notes'] ?? ''
            ];
            
            if ($payable->create($data)) {
                echo json_encode(['success' => true, 'message' => 'Hutang berhasil ditambahkan']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menambahkan hutang']);
            }
        }
        break;
        
    case 'markAsPaid':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($payable->markAsPaid($id)) {
                echo json_encode(['success' => true, 'message' => 'Hutang berhasil dibayar']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal membayar hutang']);
            }
        }
        break;
        
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $data = [
                'supplier_id' => $_POST['supplier_id'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'due_date' => $_POST['due_date'],
                'notes' => $_POST['notes'] ?? ''
            ];
            
            if ($payable->update($id, $data)) {
                echo json_encode(['success' => true, 'message' => 'Hutang berhasil diupdate']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengupdate hutang']);
            }
        }
        break;
        
    case 'getById':
        if (isset($_GET['id'])) {
            $data = $payable->getById($_GET['id']);
            echo json_encode($data);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
        }
        break;
        
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($payable->delete($id)) {
                echo json_encode(['success' => true, 'message' => 'Hutang berhasil dihapus']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus hutang']);
            }
        }
        break;
        
    case 'getAll':
        try {
            $data = $payable->getAll();
            if ($data === false) {
                echo json_encode(['success' => false, 'message' => 'Gagal mengambil data hutang']);
            } else {
                echo json_encode($data);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'getUnpaid':
        $data = $payable->getUnpaid();
        echo json_encode($data);
        break;
        
    case 'getOverdue':
        $data = $payable->getOverdue();
        echo json_encode($data);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}

} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Server error: ' . $e->getMessage(),
        'error_details' => $e->getTraceAsString()
    ]);
}
?>
