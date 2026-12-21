<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Checkout Summary';
$items = cart_details(get_products());
$total = cart_total($items);
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
  <span class="eyebrow">FINAL REVIEW</span><h1>Checkout summary</h1>
  <p class="muted">Check the items and total before completing this demonstration checkout.</p>
</section>
<?php if (!$items): ?>
  <div class="empty-state"><h2>Nothing to checkout yet</h2><p>Your shopping cart is empty.</p><a class="button" href="index.php">Browse products</a></div>
<?php else: ?>
  <div class="checkout-card">
    <?php foreach ($items as $item): ?>
      <div class="summary-line"><span><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></span><strong><?= money($item['subtotal']) ?></strong></div>
    <?php endforeach; ?>
    <hr><div class="summary-line total-line"><span>Grand total</span><strong><?= money($total) ?></strong></div>
    <div class="notice">Demo checkout only — no payment or order is submitted.</div>
    <form method="post" action="complete.php">
      <?= csrf_field() ?><button class="button button-full" type="submit">Complete demo checkout</button>
    </form>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>