<?php

require_once __DIR__ . '/data.php';

// ===== Muc 1.6: Map category_id -> ten danh muc (Nhiem vu C) =====
$categoryMap = [];
foreach ($categories as $c) {
    $categoryMap[$c['id']] = $c['name'];
}

// ===== Nhiem vu B: Thanh tien & tong =====
$tong = 0;
foreach ($products as $p) {
    $tong += $p['price'] * $p['qty'];
}

$soSanPham = count($products);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>MiniShop — Catalog (Buoi 1)</title>
<style>
  body { font-family: system-ui, Arial, sans-serif; max-width: 960px; margin: 40px auto; padding: 0 16px; color: #222; }
  h1 { font-size: 1.4rem; }
  table { border-collapse: collapse; width: 100%; margin-top: 12px; }
  th, td { border: 1px solid #ccc; padding: .5rem .75rem; text-align: left; font-size: .95rem; }
  th { background: #f3f4f6; }
  .summary { background: #f9f9f9; border: 1px solid #ddd; padding: 12px 16px; border-radius: 6px; margin-top: 20px; }
  pre { background: #111; color: #0f0; padding: 12px; border-radius: 6px; overflow-x: auto; }
</style>
</head>
<body>

<h1>MiniShop — Catalog (Buoi 1)</h1>

<table>
    <thead>
        <tr>
            <th>SKU</th>
            <th>Ten</th>
            <th>Danh muc</th>
            <th>Gia</th>
            <th>So luong</th>
            <th>Thanh tien</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <?php $thanhTien = $p['price'] * $p['qty']; ?>
            <tr>
                <td><?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($categoryMap[$p['category_id']] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format($p['price']) ?></td>
                <td><?= $p['qty'] ?></td>
                <td><?= number_format($thanhTien) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="summary">
    <p>So san pham = <strong><?= $soSanPham ?></strong></p>
    <p>Tong gia tri kho = <strong><?= $tong ?></strong></p>
</div>

<h2>Debug (Nhiem vu D)</h2>
<pre><?php
    var_dump($products);
?></pre>

<!-- MS_EXPECT product_count=<?= $soSanPham ?> inventory_value=<?= $tong ?> -->

</body>
</html>
