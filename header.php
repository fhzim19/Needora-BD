<?php
$cartCount = array_sum($_SESSION['cart']);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Needora BD — simple budget-first online shopping.">
  <title><?= e($pageTitle ?? 'Needora BD') ?> | Needora BD</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">N</span><span>needora<small>SMART BUDGET SHOPPING</small></span></a>
  <nav><a href="index.php">Home</a><a href="index.php#catalogue">Categories</a><a href="cart.php" class="cart-link">Cart <b><?= (int)$cartCount ?></b></a></nav>
</header>
<main class="container">
<?php if ($flash): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>