<?php
require_once 'config.php';
requireLogin();

$conn = getDBConnection();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = 'Semua field harus diisi!';
        $messageType = 'error';
    } elseif (strlen($new_password) < 6) {
        $message = 'Password baru minimal 6 karakter!';
        $messageType = 'error';
    } elseif ($new_password !== $confirm_password) {
        $message = 'Password baru dan konfirmasi password tidak cocok!';
        $messageType = 'error';
    } else {
        try {
            // Ambil password saat ini untuk verifikasi
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            // Cek password lama benar atau tidak
            if (password_verify($current_password, $user['password'])) {
                // Simpan password baru
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updateStmt->execute([$hashed_password, $_SESSION['user_id']]);
                
                $message = 'Password berhasil diubah!';
                $messageType = 'success';
            } else {
                $message = 'Password lama tidak sesuai!';
                $messageType = 'error';
            }
        } catch(PDOException $e) {
            $message = 'Gagal mengubah password: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <nav class="nav">
        <div>🔐 Ubah Password</div>
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </nav>
    
    <div class="page">
        <div class="container">
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <h2>Ubah Password Akun</h2>
            <div class="spacer"></div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="current_password">Password Lama *</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">Password Baru *</label>
                    <input type="password" id="new_password" name="new_password" required minlength="6">
                    <div class="subtitle" style="text-align:left; margin-top:6px;">Minimal 6 karakter</div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password Baru *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                
                <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" id="showPass" onclick="togglePassword()" style="width:auto;">
                    <label for="showPass" style="margin:0;">Tampilkan Password</label>
                </div>
                
                <button type="submit" class="btn">Ubah Password</button>
            </form>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const currentPassword = document.getElementById('current_password');
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            const checkbox = document.getElementById('showPass');
            
            const type = checkbox.checked ? 'text' : 'password';
            currentPassword.type = type;
            newPassword.type = type;
            confirmPassword.type = type;
        }
    </script>
</body>
</html>