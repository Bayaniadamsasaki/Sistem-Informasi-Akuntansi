<?php
require_once '../config/database.php';
require_once '../models/Receivable.php';

header('Content-Type: application/json');

$receivable = new Receivable();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'customer_id' => $_POST['customer_id'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'due_date' => $_POST['due_date'],
                'status' => $_POST['status'] ?? 'unpaid',
                'notes' => $_POST['notes'] ?? ''
            ];
            
            if ($receivable->create($data)) {
                echo json_encode(['success' => true, 'message' => 'Piutang berhasil ditambahkan']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menambahkan piutang']);
            }
        }
        break;
        
    case 'markAsPaid':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($receivable->markAsPaid($id)) {
                echo json_encode(['success' => true, 'message' => 'Pembayaran piutang berhasil diterima']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menerima pembayaran piutang']);
            }
        }
        break;
        
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($receivable->delete($id)) {
                echo json_encode(['success' => true, 'message' => 'Piutang berhasil dihapus']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus piutang']);
            }
        }
        break;
        
    case 'getAll':
        $data = $receivable->getAll();
        echo json_encode($data);
        break;
        
    case 'getUnpaid':
        $data = $receivable->getUnpaid();
        echo json_encode($data);
        break;
        
    case 'getOverdue':
        $data = $receivable->getOverdue();
        echo json_encode($data);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}
?>
