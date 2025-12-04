<?php
require_once 'models/TransactionModel.php';
require_once 'models/ProductModel.php';

class TransactionViewModel extends BaseViewModel {
    public function __construct() {
        $this->model = new TransactionModel();
    }

    public function index() {
        $dataList = $this->model->getAllWithRelations();
        $this->view('transactions/list', ['dataList' => $dataList]);
    }

    public function create() {
        $products = (new ProductModel())->getAll();
        $this->view('transactions/form', ['action' => 'add', 'products' => $products]);
    }

    public function edit($id) {
        $data = $this->model->getById($id);
        $products = (new ProductModel())->getAll();
        $this->view('transactions/form', ['action' => 'edit', 'data' => $data, 'products' => $products]);
    }

    public function store() {
        $data = [
            'product_id' => $_POST['product_id'],
            'quantity' => $_POST['quantity'],
            'transaction_date' => $_POST['transaction_date']
        ];
        $id = $_POST['id'] ?? null;
        $this->model->save($data, $id);
        $this->redirect('transactions');
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->redirect('transactions');
    }
}
