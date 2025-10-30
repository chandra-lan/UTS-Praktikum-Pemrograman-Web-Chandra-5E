<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = htmlspecialchars($_POST['full_name']);
    $phone = htmlspecialchars($_POST['phone']);
    
    // Validasi
    if (empty($email) || empty($password) || empty($full_name)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check apakah email sudah terdaftar
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = 'Email sudah terdaftar! Gunakan email lain.';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Generate activation token (random 32 char)
                $activation_token = bin2hex(random_bytes(16));
                // Insert user baru
                $stmt = $conn->prepare("
                    INSERT INTO users (email, password, full_name, phone, activation_token, status) 
                    VALUES (?, ?, ?, ?, ?, 'PENDING')
                ");
                $stmt->execute([$email, $hashed_password, $full_name, $phone, $activation_token]);
                // Kirim email aktivasi
                $activation_link = BASE_URL . "activate.php?token=" . $activation_token;
                $email_subject = "Aktivasi Akun Admin Gudang";
                $email_message = "<html><body style='font-family: Arial, sans-serif;'>"
                    . "<h2>Aktivasi Akun Admin Gudang</h2>"
                    . "<p>Halo, $full_name<br>Terima kasih telah mendaftar. Untuk mengaktifkan akun Anda, silakan klik tombol di bawah:</p>"
                    . "<p><a href='$activation_link' style='display:inline-block;padding:13px 26px;background:#667eea;color:#fff;text-decoration:none;border-radius:7px;font-size:17px;'>Aktivasi Akun</a></p>"
                    . "<p>Atau salin link berikut ke browser:</p><p>$activation_link</p>"
                    . "<br><p>Jika tidak merasa mendaftar, abaikan email ini.</p>"
                    . "<br><p>Salam,<br>Admin Gudang</p>"
                    . "</body></html>";
                sendEmail($email, $email_subject, $email_message);
                $success = 'Registrasi berhasil! Silakan cek email Anda untuk aktivasi akun.';
            }
        } catch(PDOException $e) {
            $error = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin Gudang</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="page">
        <div class="container">
            <h2 class="center">Registrasi Admin Gudang</h2>
            <p class="subtitle">Daftarkan diri Anda sebagai Admin Gudang</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">Nama Lengkap *</label>
                    <input type="text" id="full_name" name="full_name" required 
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email (Username) *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">No. Telepon</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                
                <button type="submit" class="btn">Daftar Sekarang</button>
            </form>
            
            <div class="links">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>
</body>
</html>