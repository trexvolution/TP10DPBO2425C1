<?php
session_start();

// Load Core Files
require_once 'config/Database.php';
require_once 'core/BaseModel.php';
require_once 'core/BaseViewModel.php';

// Simple Router
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Routing Controller
switch ($page) {
    case 'categories':
        require_once 'viewmodels/CategoryViewModel.php';
        $vm = new CategoryViewModel();
        break;
    case 'products':
        require_once 'viewmodels/ProductViewModel.php';
        $vm = new ProductViewModel();
        break;
    case 'suppliers':
        require_once 'viewmodels/SupplierViewModel.php';
        $vm = new SupplierViewModel();
        break;
    case 'transactions':
        require_once 'viewmodels/TransactionViewModel.php';
        $vm = new TransactionViewModel();
        break;
    case 'home':
    default:
        // --- PERBAIKAN DI SINI ---
        // Kita harus mendefinisikan $content sebelum memanggil layout.php
        // agar tidak error "Undefined variable $content"
        
        $content = 'views/home.php'; // Arahkan ke file home.php yang baru dibuat
        require_once 'views/layout.php';
        exit;
}

// Dispatch Action berdasarkan parameter URL
if ($action == 'create') {
    $vm->create();
} elseif ($action == 'store') {
    $vm->store();
} elseif ($action == 'edit' && $id) {
    $vm->edit($id);
} elseif ($action == 'delete' && $id) {
    $vm->delete($id);
} else {
    $vm->index();
}