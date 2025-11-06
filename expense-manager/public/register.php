<?php
require_once __DIR__ . '/../db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$username || !$email || !$password) {
        $errors[] = 'Vui lòng nhập đầy đủ thông tin.';
    }
    if ($password !== $password2) {
        $errors[] = 'Mật khẩu không khớp.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username hoặc email đã được sử dụng.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, $hash]);
            $userId = $pdo->lastInsertId();

            $defaults = ['Ăn uống','Di chuyển','Tiền nhà','Giải trí'];
            $ins = $pdo->prepare('INSERT INTO categories (user_id, name) VALUES (?, ?)');
            foreach ($defaults as $d) { $ins->execute([$userId, $d]); }

            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            header('Location: index.php');
            exit;
        }
    }
}

require __DIR__ . '/partials/header.php';
?>
<h2>Đăng ký</h2>
<?php if ($errors): ?>
  <div class="errors"><?php echo implode('<br>', $errors); ?></div>
<?php endif; ?>
<form method="post">
  <label>Username<br><input name="username" required></label>
  <label>Email<br><input name="email" type="email" required></label>
  <label>Mật khẩu<br><input name="password" type="password" required></label>
  <label>Nhập lại mật khẩu<br><input name="password2" type="password" required></label>
  <button type="submit">Đăng ký</button>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>