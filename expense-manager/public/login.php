<?php
require_once __DIR__ . '/../db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $errors[] = 'Vui lòng nhập username và mật khẩu.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Thông tin đăng nhập không đúng.';
        }
    }
}

require __DIR__ . '/partials/header.php';
?>
<h2>Đăng nhập</h2>
<?php if ($errors): ?>
  <div class="errors"><?php echo implode('<br>', $errors); ?></div>
<?php endif; ?>
<form method="post">
  <label>Username hoặc Email<br><input name="username" required></label>
  <label>Mật khẩu<br><input name="password" type="password" required></label>
  <button type="submit">Đăng nhập</button>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>