<?php
require_once '../config/database.php';
require_once '../models/Supplier.php';

header('Content-Type: application/json');

$supplier = new Supplier();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getAll':
        $data = $supplier->getAll();
        echo json_encode($data);
        break;
        
    case 'getById':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = $supplier->getById($id);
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
            
            if ($supplier->create($data)) {
                echo json_encode(['success' => true, 'message' => 'Supplier berhasil ditambahkan']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menambahkan supplier']);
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
            
            if ($supplier->update($id, $data)) {
                echo json_encode(['success' => true, 'message' => 'Supplier berhasil diupdate']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengupdate supplier']);
            }
        }
        break;
        
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($supplier->delete($id)) {
                echo json_encode(['success' => true, 'message' => 'Supplier berhasil dihapus']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus supplier']);
            }
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}
?>
