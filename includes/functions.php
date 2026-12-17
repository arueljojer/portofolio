<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function db_all($conn, $sql) {
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : array();
}
function db_one($conn, $sql) {
    $result = $conn->query($sql);
    return $result ? $result->fetch_assoc() : null;
}
function setting($conn, $key, $default='') {
    $stmt = $conn->prepare('SELECT setting_value FROM pengaturan WHERE setting_key=? LIMIT 1');
    if (!$stmt) return $default;
    $stmt->bind_param('s', $key); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
    return $row ? $row['setting_value'] : $default;
}
function is_admin() { return !empty($_SESSION['admin_id']); }
function require_admin() {
    if (!is_admin()) { header('Location: login.php'); exit; }
}
function upload_image($field, $folder='general') {
    if (empty($_FILES[$field]['name'])) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    if ($_FILES[$field]['size'] > 5 * 1024 * 1024) return null;
    $info = @getimagesize($_FILES[$field]['tmp_name']);
    if (!$info) return null;
    $mime = isset($info['mime']) ? $info['mime'] : '';
    $allowed = array('image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp');
    if (!isset($allowed[$mime])) return null;
    $dir = dirname(__DIR__) . '/uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) return 'uploads/' . $folder . '/' . $name;
    return null;
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check() {
    return isset($_POST['csrf']) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}
?>
