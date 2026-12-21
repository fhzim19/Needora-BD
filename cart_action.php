<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php'); exit;
}
verify_csrf();
$action = $_POST['action'] ?? '';
$id = trim($_POST['product_id'] ?? '');
$products = get_products();
$validIds = array_column($products, 'id');
if ($action === 'add' && in_array($id, $validIds, true)) {
    $_SESSION['cart'][$id] = min(99, (int)($_SESSION['cart'][$id] ?? 0) + 1);
    set_flash('Product added to your cart.');
} elseif ($action === 'update') {
    foreach (($_POST['qty'] ?? []) as $productId => $quantity) {
        if (in_array((string)$productId, $validIds, true)) {
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
            if ($quantity === false || $quantity <= 0) unset($_SESSION['cart'][$productId]);
            else $_SESSION['cart'][$productId] = min(99, $quantity);
        }
    }
    set_flash('Cart updated.');
} elseif ($action === 'remove' && in_array($id, $validIds, true)) {
    unset($_SESSION['cart'][$id]);
    set_flash('Product removed.');
} else {
    set_flash('The requested cart action could not be completed.');
}
$back = $_POST['return_to'] ?? 'cart.php';
if (!in_array($back, ['index.php', 'cart.php'], true)) $back = 'cart.php';
header('Location: ' . $back); exit;