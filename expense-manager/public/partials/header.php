<?php
require_once __DIR__ . '/../../db.php';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Quản lý chi tiêu</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">Quản lý chi tiêu cá nhân</a></h1>
    <nav>
      <?php if (is_logged_in()): ?>
        <a href="index.php">Dashboard</a>
        <a href="add_expense.php">Thêm</a>
        <a href="categories.php">Danh mục</a>
        <a href="logout.php">Đăng xuất</a>
      <?php else: ?>
        <a href="login.php">Đăng nhập</a>
        <a href="register.php">Đăng ký</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">