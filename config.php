<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'user_management');

// Konfigurasi Email SMTP (PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com');  // Untuk Gmail
define('SMTP_PORT', 587);               // Port TLS
define('SMTP_USERNAME', '12345c4n12345@gmail.com');   // Ganti dengan email SMTP
define('SMTP_PASSWORD', 'uezqawzbqtdfxnlw'); // App Password Gmail
define('FROM_EMAIL', '12345c4n12345@gmail.com');      // Email pengirim
define('FROM_NAME', 'Sistem Manajemen Gudang');    // Nama pengirim

// Base URL aplikasi
define('BASE_URL', 'http://localhost/UAS/');

require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function getDBConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $conn;
    } catch(PDOException $e) {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}

// Fungsi untuk mengirim email menggunakan PHPMailer
function sendEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);

    try {

        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($to);
        $mail->addReplyTo(FROM_EMAIL, FROM_NAME);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);

        $mail->send();

        logEmail($to, $subject, 'SUCCESS');
        return true;
    } catch (Exception $e) {
        logEmail($to, $subject, 'FAILED: ' . $mail->ErrorInfo);
        error_log("Email gagal dikirim ke {$to}: {$mail->ErrorInfo}");
        return false;
    }
}

// Logs Email yang telah dikirim
function logEmail($to, $subject, $status) {
    $logFile = __DIR__ . '/Logs_email.txt';
    $logContent = "\n=== Email Log ===\n";
    $logContent .= "Waktu: " . date('Y-m-d H:i:s') . "\n";
    $logContent .= "Kepada: $to\n";
    $logContent .= "Subjek: $subject\n";
    $logContent .= "Status: $status\n";
    $logContent .= "================\n";
    file_put_contents($logFile, $logContent, FILE_APPEND);
}

// Autentikasi Pengguna
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
?>
