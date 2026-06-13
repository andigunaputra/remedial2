<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'SmartCampus Facility' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .sidebar { min-height: 100vh; background: #1a237e; }
        .sidebar a { color: #b0bec5; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #283593; color: #fff; }
        .sidebar .brand { color: #fff; font-size: 1.2rem; font-weight: bold; padding: 20px; border-bottom: 1px solid #283593; }
        .badge-ringan { background: #4caf50; }
        .badge-sedang { background: #ff9800; }
        .badge-berat { background: #f44336; }
        .main-content { padding: 30px; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar col-md-2">
        <div class="brand"><i class="bi bi-building"></i> SmartCampus</div>
        <a href="<?= BASE_URL ?>index.php?page=dashboard" class="<?= ($page??'')=='dashboard'?'active':'' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= BASE_URL ?>index.php?page=laporan&action=index" class="<?= ($page??'')=='laporan'?'active':'' ?>">
            <i class="bi bi-file-earmark-text"></i> Laporan
        </a>
        <a href="<?= BASE_URL ?>index.php?page=laporan&action=create">
            <i class="bi bi-plus-circle"></i> Tambah Laporan
        </a>
        <hr style="border-color:#283593">
        <a href="<?= BASE_URL ?>index.php?page=auth&action=logout" class="text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <div style="color:#78909c; padding:20px; font-size:0.8rem;">
            Login sebagai:<br><strong style="color:#fff"><?= htmlspecialchars($_SESSION['user_nama'] ?? '') ?></strong>
        </div>
    </div>
    <div class="col-md-10 main-content">
