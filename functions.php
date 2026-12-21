<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function money($amount): string {
    return '৳' . number_format((float)$amount, 2);
}
function get_products(): array {
    global $PRODUCTS;
    return $PRODUCTS;
}
function get_categories(array $products): array {
    $categories = array_values(array_unique(array_column($products, 'category')));
    sort($categories);
    array_unshift($categories, 'All');
    return $categories;
}
function cart_details(array $products): array {
    $lookup = [];
    foreach ($products as $product) $lookup[$product['id']] = $product;
    $items = [];
    foreach ($_SESSION['cart'] as $id => $quantity) {
        if (!isset($lookup[$id])) continue;
        $product = $lookup[$id];
        $quantity = max(1, min(99, (int)$quantity));
        $product['quantity'] = $quantity;
        $product['subtotal'] = $product['price'] * $quantity;
        $items[] = $product;
    }
    return $items;
}
function cart_total(array $items): float {
    return array_reduce($items, fn($sum, $item) => $sum + $item['subtotal'], 0.0);
}
function set_flash(string $message): void {
    $_SESSION['flash'] = $message;
}
