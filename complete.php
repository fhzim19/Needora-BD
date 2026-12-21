<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: checkout.php'); exit; }
verify_csrf();
$items = cart_details(get_products());
if (!$items) { header('Location: index.php'); exit; }
$_SESSION['last_order_total'] = cart_total($items);
$_SESSION['cart'] = [];
$pageTitle = 'Checkout Complete';
require __DIR__ . '/includes/header.php';
?>
<div class="success-card">
  <div class="success-mark">✓</div><span class="eyebrow">DEMO COMPLETED</span>
  <h1>Thank you for trying Needora BD!</h1>
  <p>Your demo checkout summary was completed successfully.</p>
  <p class="success-total">Total: <?= money((float)$_SESSION['last_order_total']) ?></p>
  <p class="tiny muted">No real payment was collected and no order was sent to a seller.</p>
  <a class="button" href="index.php">Continue shopping</a>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>