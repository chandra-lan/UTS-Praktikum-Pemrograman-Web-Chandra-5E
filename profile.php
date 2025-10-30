<?php
require_once 'config.php';
requireLogin();

$conn = getDBConnection();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = htmlspecialchars($_POST['full_name']);
    $phone = htmlspecialchars($_POST['phone']);
    
    if (empty($full_name)) {
        $message = 'Nama lengkap harus diisi!';
        $messageType = 'error';
    } else {
        try {
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$full_name, $phone, $_SESSION['user_id']]);
            
            // Update session
            $_SESSION['user_name'] = $full_name;
            
            $message = 'Profil berhasil diperbarui!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Gagal memperbarui profil: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .profile-header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .profile-name {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .profile-email {
            color: #666;
        }
        
        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        input:disabled {
            background: #f5f5f5;
            color: #999;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>👤 Profil Saya</h1>
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </nav>
    
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($userData['full_name'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo htmlspecialchars($userData['full_name']); ?></div>
                <div class="profile-email"><?php echo htmlspecialchars($userData['email']); ?></div>
            </div>
            
            <h2>Informasi Akun</h2>
            
            <div class="info-row">
                <div class="info-label">Status Akun</div>
                <div class="info-value">
                    <span class="status-badge status-<?php echo strtolower($userData['status']); ?>">
                        <?php echo $userData['status']; ?>
                    </span>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Terdaftar Sejak</div>
                <div class="info-value"><?php echo date('d F Y, H:i', strtotime($userData['created_at'])); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Terakhir Diperbarui</div>
                <div class="info-value"><?php echo date('d F Y, H:i', strtotime($userData['updated_at'])); ?></div>
            </div>
        </div>
        
        <div class="card">
            <h2>Edit Profil</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email (Username)</label>
                    <input type="email" value="<?php echo htmlspecialchars($userData['email']); ?>" disabled>
                    <small style="color: #999;">Email tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="full_name" required 
                           value="<?php echo htmlspecialchars($userData['full_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="tel" name="phone" 
                           value="<?php echo htmlspecialchars($userData['phone']); ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>