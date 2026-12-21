<?php
require_once __DIR__ . '/includes/bootstrap.php';
$category = trim($_GET['category'] ?? 'All');
$maxBudget = filter_input(INPUT_GET, 'max_budget', FILTER_VALIDATE_FLOAT);
if ($maxBudget === false || $maxBudget === null || $maxBudget < 0) $maxBudget = null;
$products = get_products();
$filtered = array_values(array_filter($products, function ($p) use ($category, $maxBudget) {
    $categoryOk = ($category === 'All' || $p['category'] === $category);
    $budgetOk = ($maxBudget === null || $p['price'] <= $maxBudget);
    return $categoryOk && $budgetOk;
}));
$categories = get_categories($products);
$pageTitle = 'Smart Budget Shopping';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <span class="eyebrow">✦ SMART BUDGET SHOPPING</span>
    <h1>Buy what you need.<br><em>Stay within budget.</em></h1>
    <p>Useful everyday products, clear prices, and a shopping cart that keeps your spending visible.</p>
    <div class="hero-actions"><a class="button button-light" href="#catalogue">Explore products <span aria-hidden="true">↗</span></a><span class="hero-note">Good finds. Better prices.</span></div>
  </div>
  <div class="hero-card"><div class="hero-orbit">✦</div>
    <span class="hero-card-label">BUDGET TIP</span>
    <strong>Plan first.<br>Shop smarter.</strong>
    <small>Filter products by your maximum price.</small>
  </div>
</section>
<div class="benefit-strip"><div><span>✦</span><strong>Budget friendly</strong><small>Prices that make sense</small></div><div><span>♡</span><strong>Everyday essentials</strong><small>Useful things, all in one place</small></div><div><span>✓</span><strong>Simple shopping</strong><small>Easy cart and clear totals</small></div></div>

<section class="filter-panel" id="catalogue">
  <div>
    <span class="eyebrow">PRODUCT CATALOGUE</span>
    <h2>Find your essentials</h2>
    <p class="muted">Showing <?= count($filtered) ?> of <?= count($products) ?> products</p>
  </div>
  <form class="filter-form" method="get" action="index.php">
    <label>Category
      <select name="category">
        <?php foreach ($categories as $item): ?>
          <option value="<?= e($item) ?>" <?= $category === $item ? 'selected' : '' ?>><?= e($item) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Maximum budget (BDT)
      <input type="number" name="max_budget" min="0" step="1" placeholder="e.g. 500"
        value="<?= $maxBudget !== null ? e((string)$maxBudget) : '' ?>">
    </label>
    <button class="button" type="submit">Apply filter</button>
    <a class="clear-link" href="index.php">Clear</a>
  </form>
</section>

<section class="product-grid" id="productGrid">
<?php if (!$filtered): ?>
  <div class="empty-state"><h3>No products found</h3><p>Try another category or increase your budget.</p></div>
<?php endif; ?>
<?php foreach ($filtered as $product): ?>
  <article class="product-card">
    <div class="product-art <?= e($product['theme']) ?>">
      <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
      <span class="image-fallback"><?= e($product['symbol']) ?></span>
      <small><?= e($product['category']) ?></small><b class="photo-tag">POPULAR PICK</b>
    </div>
    <div class="product-info">
      <span class="product-category"><?= e($product['category']) ?></span>
      <h3><?= e($product['name']) ?></h3>
      <p><?= e($product['description']) ?></p>
      <div class="product-bottom">
        <strong><?= money($product['price']) ?></strong>
        <form method="post" action="cart_action.php">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= e($product['id']) ?>">
          <button class="button button-small" type="submit">+ Add to cart</button>
        </form>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>