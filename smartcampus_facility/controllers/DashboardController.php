<?php
require_once __DIR__ . '/../models/LaporanModel.php';

class DashboardController {
    private $model;

    public function __construct() {
        $this->model = new LaporanModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'index.php?page=auth&action=login');
            exit;
        }
        $stats = $this->model->getDashboardStats($_SESSION['user_id']);
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
