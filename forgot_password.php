<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (empty($email)) {
        $error = 'Email harus diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } else {
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("SELECT id, email, full_name FROM users WHERE email = ? AND status = 'ACTIVE'");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                // Generate reset token
                $reset_token = generateToken();
                $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Update user dengan reset token
                $updateStmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
                $updateStmt->execute([$reset_token, $expiry, $user['id']]);
                
                // Kirim email reset password
                $reset_link = BASE_URL . "reset_password.php?token=" . $reset_token;
                $email_subject = "Reset Password Akun Admin Gudang";
                $email_message = "
                    <html>
                    <body style='font-family: Arial, sans-serif;'>
                        <h2>Reset Password</h2>
                        <p>Halo, {$user['full_name']}!</p>
                        <p>Kami menerima permintaan untuk mereset password akun Anda.</p>
                        <p>Silakan klik tautan di bawah ini untuk membuat password baru:</p>
                        <p><a href='$reset_link' style='background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px;'>Reset Password</a></p>
                        <p>Atau salin link berikut ke browser Anda:</p>
                        <p>$reset_link</p>
                        <p>Link ini akan berlaku selama 1 jam.</p>
                        <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
                        <br>
                        <p>Salam,<br>Tim Admin Gudang</p>
                    </body>
                    </html>
                ";
                
                sendEmail($email, $email_subject, $email_message);
                
                $success = 'Link reset password telah dikirim ke email Anda. Silakan cek inbox Anda.';
            } else {
                $success = 'Jika email terdaftar, link reset password akan dikirim ke email Anda.';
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
    <title>Lupa Password</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="page">
        <div class="container">
            <h2 class="center">Lupa Password?</h2>
            <p class="subtitle">Masukkan email Anda, kami kirim link untuk mereset password.</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           placeholder="nama@email.com">
                </div>
                
                <button type="submit" class="btn">Kirim Link Reset</button>
            </form>
            
            <div class="links">
                <a href="login.php">← Kembali ke Login</a>
            </div>
        </div>
    </div>
</body>
</html>