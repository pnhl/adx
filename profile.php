<?php
require_once 'config/db.php';
require_once 'config/auth_middleware.php';

requireAuth();
$userId = getCurrentUserId();
$pdo = getDB();
$stmt = $pdo->prepare('SELECT name, email, passcode FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

$hasPasscode = !empty($user['passcode']);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ cá nhân</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Hồ sơ cá nhân</h1>
        <form id="passcode-form">
            <label for="passcode">Passcode để xóa ca đã chấm công:</label>
            <input type="password" id="passcode" name="passcode" minlength="4" required>
            <button type="submit">Cập nhật passcode</button>
        </form>
        <div id="passcode-status">
            <?php if ($hasPasscode): ?>
                <span style="color:green">Đã thiết lập passcode</span>
            <?php else: ?>
                <span style="color:red">Chưa thiết lập passcode</span>
            <?php endif; ?>
        </div>
    </div>
    <script>
    document.getElementById('passcode-form').onsubmit = async function(e) {
        e.preventDefault();
        const passcode = document.getElementById('passcode').value;
        const res = await fetch('api/passcode.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ passcode })
        });
        const data = await res.json();
        alert(data.message);
        location.reload();
    };
    </script>
</body>
</html>
