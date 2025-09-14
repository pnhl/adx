<?php
require_once 'config/db.php';
require_once 'config/auth_middleware.php';

requireAuth();

$userId = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $newPasscode = $input['passcode'] ?? '';
    if (!$newPasscode || strlen($newPasscode) < 4) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Passcode phải có ít nhất 4 ký tự']);
        exit;
    }
    $hashed = password_hash($newPasscode, PASSWORD_DEFAULT);
    $pdo = getDB();
    $stmt = $pdo->prepare('UPDATE users SET passcode = ? WHERE id = ?');
    $stmt->execute([$hashed, $userId]);
    echo json_encode(['success' => true, 'message' => 'Đã cập nhật passcode thành công']);
    exit;
}

// GET: trả về trạng thái passcode
$pdo = getDB();
$stmt = $pdo->prepare('SELECT passcode FROM users WHERE id = ?');
$stmt->execute([$userId]);
$row = $stmt->fetch();
$hasPasscode = !empty($row['passcode']);
echo json_encode(['success' => true, 'has_passcode' => $hasPasscode]);
