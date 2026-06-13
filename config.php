<?php
// ============================================================
//  config.php  —  Konfigurasi Database & Helper Global
//  Edit DB_USER dan DB_PASS sesuai setting MySQL Anda
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'sate_db');
define('DB_USER',    'root');      // ← ganti sesuai user MySQL Anda
define('DB_PASS',    '');          // ← ganti sesuai password MySQL Anda
define('DB_CHARSET', 'utf8mb4');

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');

/* ── Koneksi PDO (singleton) ── */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        die(json_encode(['success'=>false,'message'=>'Koneksi DB gagal: '.$e->getMessage()]));
    }
    return $pdo;
}

/* ── JSON response ── */
function jsonRes(bool $ok, string $msg='', $data=null): void {
    header('Content-Type: application/json');
    $r = ['success'=>$ok,'message'=>$msg];
    if ($data !== null) $r['data'] = $data;
    echo json_encode($r, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ── Session ── */
if (session_status() === PHP_SESSION_NONE) session_start();

/* ── Wajib login admin ── */
function requireAdmin(): void {
    if (empty($_SESSION['admin_id'])) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) { jsonRes(false,'Unauthorized'); }
        header('Location: ' . (strpos($_SERVER['REQUEST_URI'],'/admin/')!==false ? '' : 'admin/') . 'login.php');
        exit;
    }
}

/* ── Upload gambar helper ── */
function uploadGambar(array $file, string $folder, int $maxMB=2): string|false {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > $maxMB*1024*1024) return false;
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime,['image/jpeg','image/png','image/webp'])) return false;
    $ext  = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $dir  = UPLOAD_DIR.$folder.'/';
    if (!is_dir($dir)) mkdir($dir,0755,true);
    $name = $folder.'_'.uniqid().'.'.$ext;
    if (!move_uploaded_file($file['tmp_name'],$dir.$name)) return false;
    return UPLOAD_URL.$folder.'/'.$name;
}
