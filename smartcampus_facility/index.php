<?php
session_start();
require_once 'config.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Routing sederhana
switch ($page) {
    case 'auth':
        require_once 'controllers/AuthController.php';
        $ctrl = new AuthController();
        if ($action === 'login') $ctrl->login();
        elseif ($action === 'register') $ctrl->register();
        elseif ($action === 'logout') $ctrl->logout();
        break;

    case 'laporan':
        require_once 'controllers/LaporanController.php';
        $ctrl = new LaporanController();
        if ($action === 'index') $ctrl->index();
        elseif ($action === 'create') $ctrl->create();
        elseif ($action === 'store') $ctrl->store();
        elseif ($action === 'edit') $ctrl->edit();
        elseif ($action === 'update') $ctrl->update();
        elseif ($action === 'delete') $ctrl->delete();
        else $ctrl->index();
        break;

    case 'dashboard':
    default:
        require_once 'controllers/DashboardController.php';
        $ctrl = new DashboardController();
        $ctrl->index();
        break;
}
