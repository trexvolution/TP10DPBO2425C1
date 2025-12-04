<?php
require_once 'models/SupplierModel.php';

class SupplierViewModel extends BaseViewModel {
    public function __construct() {
        $this->model = new SupplierModel();
    }

    public function index() {
        $dataList = $this->model->getAll();
        $this->view('suppliers/list', ['dataList' => $dataList]);
    }

    public function create() {
        $this->view('suppliers/form', ['action' => 'add']);
    }

    public function edit($id) {
        $data = $this->model->getById($id);
        $this->view('suppliers/form', ['action' => 'edit', 'data' => $data]);
    }

    public function store() {
        $data = ['company_name' => $_POST['company_name'], 'contact_email' => $_POST['contact_email']];
        $id = $_POST['id'] ?? null;
        $this->model->save($data, $id);
        $this->redirect('suppliers');
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->redirect('suppliers');
    }
}
