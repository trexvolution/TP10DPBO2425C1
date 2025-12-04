<?php
class BaseViewModel {
    protected $model;

    // Fungsi Render View
    protected function view($viewPath, $data = []) {
        extract($data); // Ubah array jadi variabel
        $content = "views/$viewPath.php";
        require "views/layout.php"; // Load layout utama
    }

    protected function redirect($page) {
        header("Location: index.php?page=$page");
        exit;
    }
}