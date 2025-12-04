<?php
require_once 'models/CategoryModel.php';

class CategoryViewModel extends BaseViewModel {
    public function __construct() {
        $this->model = new CategoryModel();
    }

    public function index() {
        $dataList = $this->model->getAll();
        $this->view('categories/list', ['dataList' => $dataList]);
    }

    public function create() {
        $this->view('categories/form', ['action' => 'add']);
    }

    public function edit($id) {
        $data = $this->model->getById($id);
        $this->view('categories/form', ['action' => 'edit', 'data' => $data]);
    }

    public function store() {
        $data = ['name' => $_POST['name'], 'description' => $_POST['description']];
        $id = $_POST['id'] ?? null;
        $this->model->save($data, $id);
        $this->redirect('categories');
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->redirect('categories');
    }
}
