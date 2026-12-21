<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Your Shopping Cart';
$products = get_products();
$cartItems = cart_details($products);
$subtotal = cart_total($cartItems);
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
  <span class="eyebrow">YOUR SELECTION</span><h1>Shopping cart</h1>
  <p class="muted">Review your items and adjust quantities before checkout.</p>
</section>
<?php if (!$cartItems): ?>
  <div class="empty-state"><h2>Your cart is empty</h2><p>Add a few useful items to get started.</p><a class="button" href="index.php">Browse products</a></div>
<?php else: ?>
  <div class="cart-layout">
    <form class="cart-table-wrap" method="post" action="cart_action.php">
      <?= csrf_field() ?><input type="hidden" name="action" value="update">
      <table class="cart-table">
        <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($cartItems as $item): ?>
          <tr>
            <td><strong><?= e($item['name']) ?></strong><small><?= e($item['category']) ?></small></td>
            <td><?= money($item['price']) ?></td>
            <td><input class="qty-input" type="number" min="0" max="99" name="qty[<?= e($item['id']) ?>]" value="<?= (int)$item['quantity'] ?>"></td>
            <td><strong><?= money($item['subtotal']) ?></strong></td>
            <td><button class="text-button" type="submit" form="remove-<?= e($item['id']) ?>">Remove</button></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <button class="button button-outline" type="submit">Update cart</button>
    </form>
    <aside class="summary-card">
      <span class="eyebrow">ORDER SUMMARY</span><h2>Estimated total</h2>
      <div class="summary-line"><span>Items</span><strong><?= array_sum(array_column($cartItems, 'quantity')) ?></strong></div>
      <div class="summary-line total-line"><span>Grand total</span><strong><?= money($subtotal) ?></strong></div>
      <p class="tiny muted">This academic prototype does not process real payments.</p>
      <a class="button button-full" href="checkout.php">View checkout summary</a>
    </aside>
  </div>
  <?php foreach ($cartItems as $item): ?>
  <form id="remove-<?= e($item['id']) ?>" method="post" action="cart_action.php" class="hidden-form">
    <?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= e($item['id']) ?>">
  </form>
  <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>