<?php
require_once '../config/database.php';
require_once '../models/Supplier.php';

header('Content-Type: application/json');

try {
    $supplier = new Supplier();
    
    // Get search term from request
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    if (!empty($search)) {
        // Search suppliers by name
        $suppliers = $supplier->searchByName($search);
    } else {
        // Get all suppliers
        $suppliers = $supplier->getAll();
    }
    
    // Format data for Select2
    $data = [];
    foreach ($suppliers as $sup) {
        $data[] = [
            'id' => $sup['id'],
            'text' => $sup['name']
        ];
    }
    
    // Add option to create new supplier
    if (!empty($search)) {
        $data[] = [
            'id' => 'new_' . $search,
            'text' => 'Tambah Supplier: ' . $search,
            'newSupplier' => true
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $data
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
