<?php
require_once 'config.php';
requireLogin();

$conn = getDBConnection();

// Get dashboard statistics
$totalProducts = $conn->query("SELECT COUNT(*) FROM products WHERE created_by = " . $_SESSION['user_id'])->fetchColumn();
$totalValue = $conn->query("SELECT SUM(quantity * price) FROM products WHERE created_by = " . $_SESSION['user_id'])->fetchColumn();
$lowStock = $conn->query("SELECT COUNT(*) FROM products WHERE quantity < 10 AND created_by = " . $_SESSION['user_id'])->fetchColumn();

// Get user info
$userStmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$userStmt->execute([$_SESSION['user_id']]);
$userData = $userStmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Gudang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .navbar .user-name {
            font-size: 14px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .welcome h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .welcome p {
            color: #666;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-card.warning .value {
            color: #ff9800;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .menu-card .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .menu-card h3 {
            margin-bottom: 10px;
        }
        
        .menu-card p {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏢 Admin Gudang</h1>
        <div class="user-info">
            <span class="user-name">👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome">
            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Produk</h3>
                <div class="value"><?php echo number_format($totalProducts); ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Nilai Stok</h3>
                <div class="value">Rp <?php echo number_format($totalValue ?: 0, 0, ',', '.'); ?></div>
            </div>
            
            <div class="stat-card warning">
                <h3>Stok Menipis</h3>
                <div class="value"><?php echo number_format($lowStock); ?></div>
            </div>
        </div>
        
        <div class="menu-grid">
            <a href="products.php" class="menu-card">
                <div class="icon">📦</div>
                <h3>Kelola Produk</h3>
                <p>Tambah, ubah, hapus data produk</p>
            </a>
            
            <a href="profile.php" class="menu-card">
                <div class="icon">👤</div>
                <h3>Profil Saya</h3>
                <p>Kelola data profil Anda</p>
            </a>
            
            <a href="change_password.php" class="menu-card">
                <div class="icon">🔐</div>
                <h3>Ubah Password</h3>
                <p>Ganti password akun Anda</p>
            </a>
        </div>
    </div>
</body>
</html>