<?php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } else {
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("SELECT id, email, password, full_name, status FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // Check status akun
                    if ($user['status'] === 'PENDING') {
                        $error = 'Akun Anda belum diaktifkan. Silakan cek email Anda untuk aktivasi.';
                    } elseif ($user['status'] === 'INACTIVE') {
                        $error = 'Akun Anda tidak aktif. Hubungi administrator.';
                    } else {
                        // Login berhasil
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['user_name'] = $user['full_name'];
                        
                        header('Location: dashboard.php');
                        exit();
                    }
                } else {
                    $error = 'Email atau password salah!';
                }
            } else {
                $error = 'Email atau password salah!';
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
    <title>Login Admin Gudang</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="page">
        <div class="container">
            <h2 class="center">Login Admin Gudang</h2>
            <p class="subtitle">Masukkan kredensial Anda</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Login</button>
            </form>
            
            <div class="links">
                <a href="forgot_password.php">Lupa Password?</a>
                <div class="spacer"></div>
                Belum punya akun? <a href="register.php"><strong>Daftar di sini</strong></a>
            </div>
        </div>
    </div>
</body>
</html>