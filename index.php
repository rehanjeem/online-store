<?php
require 'lib.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = db()->prepare('SELECT id FROM products WHERE id = ?');
    $st->execute([(int)$_POST['id']]);
    if ($id = $st->fetchColumn()) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    header('Location: index.php');
    exit;
}
page_top('Products');
echo '<div class="grid">';
foreach (db()->query('SELECT * FROM products ORDER BY id') as $p) {
    echo '<div class="card"><h3>' . e($p['name']) . '</h3><p>' . e($p['description']) . '</p><p><b>EUR '
       . number_format($p['price'], 2) . '</b></p><form method="post">' . csrf_field()
       . '<input type="hidden" name="id" value="' . (int)$p['id'] . '"><button>Add to cart</button></form></div>';
}
echo '</div></main>';
