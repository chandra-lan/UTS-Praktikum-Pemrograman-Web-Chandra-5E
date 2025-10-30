<?php
require_once 'config.php';
$message = '';
$status = 'error';

// Cek apakah ada token aktivasi di URL
if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];
    try {
        $conn = getDBConnection();
        // Cari user berdasarkan token aktivasi
        $stmt = $conn->prepare("SELECT id, status FROM users WHERE activation_token = ?");
        $stmt->execute([$token]);
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            if ($user['status'] === 'ACTIVE') {
                // Akun sudah aktif, user nggak perlu aktivasi lagi
                $message = 'Akun sudah diaktifkan sebelumnya. Silakan login.';
                $status = 'success';
            } elseif ($user['status'] === 'PENDING') {
                // Update status user jadi aktif, token dihapus supaya nggak bisa dipakai lagi
                $updateStmt = $conn->prepare("UPDATE users SET status='ACTIVE', activation_token=NULL WHERE id=?");
                $updateStmt->execute([$user['id']]);
                $message = 'Akun Anda berhasil diaktifkan! Silakan login.';
                $status = 'success';
            } else {
                // User punya status selain PENDING/ACTIVE, biasanya ini user nggak valid
                $message = 'Akun Anda tidak valid untuk aktivasi. Hubungi admin jika butuh bantuan.';
            }
        } else {
            // Tidak ada user dengan token ini atau token sudah pernah dipakai
            $message = 'Token aktivasi tidak valid atau sudah pernah digunakan.';
        }
    } catch(PDOException $e) {
        // Ada error waktu proses aktivasi, misal masalah database
        $message = 'Terjadi kesalahan: ' . $e->getMessage();
    }
} else {
    // Token tidak dikirim/ada di URL
    $message = 'Token aktivasi tidak ditemukan.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="page">
        <div class="container center">
            <div class="icon <?= $status ?>" style="font-size:56px;margin-bottom:12px;">
                <?= $status === 'success' ? '✓' : '✗'; ?>
            </div>
            <h2><?= $status === 'success' ? 'Aktivasi Berhasil!' : 'Aktivasi Gagal'; ?></h2>
            <p class="subtitle" style="margin-bottom:20px;"><?= $message ?></p>
            <?php if ($status === 'success'): ?>
                <a href="login.php" class="btn" style="width:auto;padding:10px 18px;">Login Sekarang</a>
            <?php else: ?>
                <a href="register.php" class="btn" style="width:auto;padding:10px 18px;">Kembali ke Registrasi</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>