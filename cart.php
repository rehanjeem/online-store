<?php
require 'lib.php';
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if ($cart) {
    $marks = implode(',', array_fill(0, count($cart), '?'));
    $st = db()->prepare("SELECT * FROM products WHERE id IN ($marks)");
    $st->execute(array_keys($cart));
    foreach ($st as $p) {
        $p['qty'] = $cart[$p['id']];
        $total += $p['qty'] * $p['price'];
        $items[] = $p;
    }
}
$message = '';
if (isset($_POST['clear'])) {
    unset($_SESSION['cart']);
    header('Location: cart.php');
    exit;
}
if (isset($_POST['order']) && $items) {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if ($name === '' || !$email) {
        $message = 'Please enter your name and a valid email.';
    } else {
        db()->beginTransaction();
        db()->prepare('INSERT INTO orders (customer_name, email, total) VALUES (?, ?, ?)')->execute([$name, $email, $total]);
        $orderId = db()->lastInsertId();
        $line = db()->prepare('INSERT INTO order_items (order_id, product_name, price, qty) VALUES (?, ?, ?, ?)');
        foreach ($items as $i) {
            $line->execute([$orderId, $i['name'], $i['price'], $i['qty']]);
        }
        db()->commit();
        unset($_SESSION['cart']);
        $items = [];
        $message = "Thank you. Order #$orderId has been saved (demo only, no payment).";
    }
}
page_top('Cart');
if ($message) echo '<p class="card">' . e($message) . '</p>';
if (!$items) {
    echo '<p>Your cart is empty.</p></main>';
    exit;
}
echo '<table><tr><th>Product</th><th>Qty</th><th>Price</th></tr>';
foreach ($items as $i) {
    echo '<tr><td>' . e($i['name']) . '</td><td>' . (int)$i['qty'] . '</td><td>EUR ' . number_format($i['qty'] * $i['price'], 2) . '</td></tr>';
}
echo '<tr><th colspan="2">Total</th><th>EUR ' . number_format($total, 2) . '</th></tr></table>';
echo '<form method="post" class="card">' . csrf_field() . 'Name<input name="name" required>Email<input type="email" name="email" required>'
   . '<button name="order">Place order</button> <button name="clear" formnovalidate>Empty cart</button></form></main>';
