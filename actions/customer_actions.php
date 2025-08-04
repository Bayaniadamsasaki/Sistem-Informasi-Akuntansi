<?php
require_once '../config/database.php';
require_once '../models/Customer.php';

header('Content-Type: application/json');

$customer = new Customer();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getAll':
        $data = $customer->getAll();
        echo json_encode($data);
        break;
        
    case 'getById':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = $customer->getById($id);
            echo json_encode($data);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID is required']);
        }
        break;
        
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'phone' => $_POST['phone'] ?? '',
                'address' => $_POST['address'] ?? '',
                'email' => $_POST['email'] ?? ''
            ];
            
            if ($customer->create($data)) {
                echo json_encode(['success' => true, 'message' => 'Customer berhasil ditambahkan']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menambahkan customer']);
            }
        }
        break;
        
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $data = [
                'name' => $_POST['name'],
                'phone' => $_POST['phone'] ?? '',
                'address' => $_POST['address'] ?? '',
                'email' => $_POST['email'] ?? ''
            ];
            
            if ($customer->update($id, $data)) {
                echo json_encode(['success' => true, 'message' => 'Customer berhasil diupdate']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengupdate customer']);
            }
        }
        break;
        
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($customer->delete($id)) {
                echo json_encode(['success' => true, 'message' => 'Customer berhasil dihapus']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus customer']);
            }
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}
?>
