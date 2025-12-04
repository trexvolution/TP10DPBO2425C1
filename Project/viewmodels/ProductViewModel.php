<?php
require_once 'models/ProductModel.php';
require_once 'models/CategoryModel.php';
require_once 'models/SupplierModel.php';

class ProductViewModel extends BaseViewModel {
    public function __construct() {
        $this->model = new ProductModel();
    }

    public function index() {
        $dataList = $this->model->getAllWithRelations();
        $this->view('products/list', ['dataList' => $dataList]);
    }

    public function create() {
        // Load data dropdown untuk form
        $categories = (new CategoryModel())->getAll();
        $suppliers = (new SupplierModel())->getAll();
        
        $this->view('products/form', [
            'action' => 'add',
            'categories' => $categories,
            'suppliers' => $suppliers
        ]);
    }

    public function edit($id) {
        $data = $this->model->getById($id);
        $categories = (new CategoryModel())->getAll();
        $suppliers = (new SupplierModel())->getAll();

        $this->view('products/form', [
            'action' => 'edit', 
            'data' => $data,
            'categories' => $categories,
            'suppliers' => $suppliers
        ]);
    }

    public function store() {
        $data = [
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'stock' => $_POST['stock'],
            'category_id' => $_POST['category_id'],
            'supplier_id' => $_POST['supplier_id']
        ];
        $id = $_POST['id'] ?? null;
        
        $this->model->save($data, $id);
        $this->redirect('products');
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->redirect('products');
    }
}