<?php
requireLogin();
$userInfo = getUserInfo();

// Deteksi lokasi file saat ini untuk menentukan basePath
$scriptPath = $_SERVER['SCRIPT_NAME'];
if (strpos($scriptPath, '/pages/admin/') !== false) {
    $basePath = '../../';
} elseif (strpos($scriptPath, '/pages/petugas/') !== false) {
    $basePath = '../../';
} elseif (strpos($scriptPath, '/pages/shared/') !== false) {
    $basePath = '../../';
} elseif (strpos($scriptPath, '/components/') !== false) {
    $basePath = '../';
} elseif (strpos($scriptPath, '/print/') !== false) {
    $basePath = '../';
} else {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Sistem Kasir'; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        /* Layout */
        .wrapper { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #fff;
            border-right: 1px solid #e0e0e0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 20px 18px;
            border-bottom: 1px solid #eee;
        }
        .sidebar-header h1 {
            font-size: 20px;
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
        }
        .sidebar-header .user {
            font-size: 14px;
            color: #666;
            margin-top: 8px;
        }
        .sidebar-header .badge {
            display: inline-block;
            padding: 4px 10px;
            background: #f0f0f0;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
            color: #666;
            margin-top: 6px;
            text-transform: uppercase;
        }

        /* Nav */
        .nav { padding: 8px 0; }
        .nav-title {
            padding: 12px 16px 6px;
            font-size: 11px;
            font-weight: 600;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .nav-link {
            display: block;
            padding: 10px 16px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            border-left: 2px solid transparent;
            transition: all 0.15s;
        }
        .nav-link:hover {
            background: #f8f8f8;
            color: #000;
        }
        .nav-link.active {
            background: #f0f7ff;
            color: #0066cc;
            border-left-color: #0066cc;
            font-weight: 500;
        }

        /* Logout */
        .logout {
            position: absolute;
            bottom: 0;
            width: 100%;
            border-top: 1px solid #eee;
        }
        .logout a {
            display: block;
            padding: 16px 18px;
            color: #dc3545;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .logout a:hover { background: #fff5f5; }

        /* Main */
        .main {
            margin-left: 220px;
            flex: 1;
            padding: 18px;
        }
        .page-header {
            margin-bottom: 20px;
        }
        .page-header h2 {
            font-size: 21px;
            font-weight: 600;
            color: #222;
            margin-bottom: 3px;
        }
        .page-header p {
            font-size: 13px;
            color: #777;
        }

        /* Card */
        .card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            margin-bottom: 18px;
        }
        .card-header {
            padding: 13px 16px;
            border-bottom: 1px solid #eee;
            background: #fafafa;
        }
        .card-header h3 {
            font-size: 15px;
            font-weight: 600;
            color: #333;
        }
        .card-body { padding: 16px; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        thead { background: #f8f8f8; }
        th {
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e0e0e0;
            font-size: 12px;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        tr:hover { background: #fafafa; }

        /* Form */
        .form-group { margin-bottom: 14px; }
        label {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 13px;
            font-family: inherit;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #0066cc;
        }
        textarea { resize: vertical; min-height: 70px; }

        /* Button */
        .btn {
            display: inline-block;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-primary { background: #0066cc; color: #fff; }
        .btn-primary:hover { background: #0052a3; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #c82333; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-warning:hover { background: #e0a800; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-secondary:hover { background: #5a6268; }
        .btn-sm { padding: 5px 9px; font-size: 12px; }

        /* Alert */
        .alert {
            padding: 11px 14px;
            border-radius: 3px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 16px;
        }
        .stat .label {
            font-size: 12px;
            color: #777;
            margin-bottom: 6px;
        }
        .stat .value {
            font-size: 24px;
            font-weight: 600;
            color: #222;
        }

        /* Utility */
        .text-center { text-align: center; }
        .mb-10 { margin-bottom: 10px; }
        .mb-20 { margin-bottom: 20px; }
        .mt-10 { margin-top: 10px; }
        .mt-20 { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1>Sistem Kasir</h1>
                <div class="user"><?php echo htmlspecialchars($userInfo['username']); ?></div>
                <span class="badge"><?php echo $userInfo['role']; ?></span>
            </div>

            <nav class="nav">
                <?php if (isAdmin()): ?>
                    <div class="nav-title">Menu Admin</div>
                    <a href="<?= $basePath ?>pages/shared/dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
                    <a href="<?= $basePath ?>pages/admin/penjualan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'penjualan.php' ? 'active' : ''; ?>">Riwayat Transaksi</a>
                    <a href="<?= $basePath ?>pages/admin/produk.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'produk.php' ? 'active' : ''; ?>">Data Produk</a>
                    <a href="<?= $basePath ?>pages/admin/member.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'member.php' ? 'active' : ''; ?>">Member</a>
                    <a href="<?= $basePath ?>pages/admin/user.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'user.php' ? 'active' : ''; ?>">User & Petugas</a>
                    <a href="<?= $basePath ?>pages/admin/laporan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''; ?>">Laporan</a>
                <?php else: ?>
                    <div class="nav-title">Menu Petugas</div>
                    <a href="<?= $basePath ?>pages/shared/dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
                    <a href="<?= $basePath ?>pages/petugas/pos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pos.php' ? 'active' : ''; ?>">Point of Sale</a>
                    <a href="<?= $basePath ?>pages/admin/member.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'member.php' ? 'active' : ''; ?>">Member</a>
                    <a href="<?= $basePath ?>pages/petugas/stok.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'stok.php' ? 'active' : ''; ?>">Cek Stok</a>
                    <a href="<?= $basePath ?>pages/petugas/laporan_petugas.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'laporan_petugas.php' ? 'active' : ''; ?>">Laporan Saya</a>
                <?php endif; ?>
            </nav>

            <div class="logout">
                <a href="<?= $basePath ?>logout.php" onclick="return confirm('Yakin logout?')">Logout</a>
            </div>
        </aside>

        <main class="main">