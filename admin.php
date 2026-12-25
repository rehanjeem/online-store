<?php
require 'lib.php';
$error = '';
if (isset($_POST['login'])) {
    $st = db()->prepare('SELECT password_hash FROM admins WHERE username = ?');
    $st->execute([$_POST['username'] ?? '']);
    if (password_verify($_POST['password'] ?? '', (string)$st->fetchColumn())) {
        session_regenerate_id(true);
        $_SESSION['store_admin'] = true;
    } else {
        $error = 'Wrong username or password.';
    }
}
if (isset($_POST['logout'])) unset($_SESSION['store_admin']);
$in = !empty($_SESSION['store_admin']);
if ($in && isset($_POST['add']) && trim($_POST['name']) !== '' && (float)$_POST['price'] > 0) {
    db()->prepare('INSERT INTO products (name, description, price) VALUES (?, ?, ?)')
        ->execute([trim($_POST['name']), trim($_POST['description']), (float)$_POST['price']]);
}
if ($in && isset($_POST['delete'])) {
    db()->prepare('DELETE FROM products WHERE id = ?')->execute([(int)$_POST['delete']]);
    unset($_SESSION['cart'][(int)$_POST['delete']]);
}
page_top('Admin');
if (!$in) {
    echo '<form method="post" class="card">' . csrf_field() . '<p>' . e($error) . '</p>Username<input name="username" required>Password<input type="password" name="password" required><button name="login">Log in</button></form></main>';
    exit;
}
echo '<form method="post" class="card">' . csrf_field() . '<h3>Add product</h3>Name<input name="name">Description<input name="description">Price (EUR)<input name="price" type="number" step="0.01" min="0.01"><button name="add">Add</button></form>';
echo '<h3>Products</h3><form method="post">' . csrf_field() . '<table>';
foreach (db()->query('SELECT * FROM products ORDER BY id') as $p) {
    echo '<tr><td>' . e($p['name']) . '</td><td>EUR ' . number_format($p['price'], 2) . '</td><td><button name="delete" value="' . (int)$p['id'] . '">Delete</button></td></tr>';
}
echo '</table></form><h3>Orders</h3><table><tr><th>#</th><th>Customer</th><th>Email</th><th>Total</th></tr>';
foreach (db()->query('SELECT * FROM orders ORDER BY id DESC') as $o) {
    echo '<tr><td>' . (int)$o['id'] . '</td><td>' . e($o['customer_name']) . '</td><td>' . e($o['email']) . '</td><td>EUR ' . number_format($o['total'], 2) . '</td></tr>';
}
echo '</table><form method="post">' . csrf_field() . '<button name="logout">Log out</button></form></main>';
