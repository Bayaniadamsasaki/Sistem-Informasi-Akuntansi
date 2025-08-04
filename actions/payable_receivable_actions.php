<?php
require_once '../config/database.php';
require_once '../controllers/PayableReceivableController.php';

header('Content-Type: application/json');

$controller = new PayableReceivableController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'dashboard':
        $result = $controller->getCombinedReport();
        echo json_encode($result);
        break;
        
    case 'createPayable':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'supplier_id' => $_POST['supplier_id'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'due_date' => $_POST['due_date'],
                'status' => $_POST['status'] ?? 'unpaid',
                'notes' => $_POST['notes'] ?? ''
            ];
            $result = $controller->createPayable($data);
            echo json_encode($result);
        }
        break;
        
    case 'createReceivable':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'customer_id' => $_POST['customer_id'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'due_date' => $_POST['due_date'],
                'status' => $_POST['status'] ?? 'unpaid',
                'notes' => $_POST['notes'] ?? ''
            ];
            $result = $controller->createReceivable($data);
            echo json_encode($result);
        }
        break;
        
    case 'payPayable':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $result = $controller->payPayable($id);
            echo json_encode($result);
        }
        break;
        
    case 'receivePayment':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $result = $controller->receivePayment($id);
            echo json_encode($result);
        }
        break;
        
    case 'deletePayable':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $result = $controller->deletePayable($id);
            echo json_encode($result);
        }
        break;
        
    case 'deleteReceivable':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $result = $controller->deleteReceivable($id);
            echo json_encode($result);
        }
        break;
        
    case 'getSuppliers':
        $suppliers = $controller->getAllSuppliers();
        echo json_encode($suppliers);
        break;
        
    case 'getCustomers':
        $customers = $controller->getAllCustomers();
        echo json_encode($customers);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}
?>
