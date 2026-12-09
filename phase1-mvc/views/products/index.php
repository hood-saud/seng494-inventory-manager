<div class="page-heading"><div><p class="eyebrow">INVENTORY</p><h1>Products</h1><p class="muted"><?= e($total) ?> products found</p></div>
<?php if (is_admin()) { ?><a class="button" href="<?= e(url('products.create')) ?>">+ Add product</a><?php } ?></div>
<form class="toolbar" method="get" action="index.php"><input type="hidden" name="route" value="products.index"><label class="sr-only" for="q">Search products</label><input id="q" name="q" maxlength="100" value="<?= e($q) ?>" placeholder="Search product name or SKU"><button class="button secondary">Search</button></form>
<div class="panel table-panel"><table><thead><tr><th>Product</th><th>Supplier</th><th>Price (SAR)</th><th>Stock</th><?php if (is_admin()) { ?><th>Actions</th><?php } ?></tr></thead><tbody>
<?php foreach ($products as $product) { ?><tr><td><strong><?= e($product['name']) ?></strong><small><?= e($product['sku']) ?></small></td><td><?= e($product['supplier_name']) ?></td><td><?= e(number_format((float) $product['price'], 2)) ?></td><td><span class="badge <?= $product['quantity'] <= 5 ? 'warning' : 'good' ?>"><?= e($product['quantity']) ?> in stock</span></td>
<?php if (is_admin()) { ?><td class="actions"><a href="<?= e(url('products.edit', ['id' => $product['id']])) ?>">Edit</a><a class="danger-link" href="<?= e(url('products.confirmDelete', ['id' => $product['id']])) ?>">Delete</a></td><?php } ?></tr><?php } ?>
<?php if (! $products) { ?><tr><td colspan="5" class="empty">No products found.<?php if (is_admin()) { ?> Add a supplier, then add your first product.<?php } ?></td></tr><?php } ?>
</tbody></table></div><nav class="pagination" aria-label="Product pages">
<?php if ($page > 1) { ?><a href="<?= e(url('products.index', ['page' => $page - 1, 'q' => $q])) ?>">← Previous</a><?php } ?>
<span>Page <?= e($page) ?> of <?= e(max(1, (int) ceil($total / 12))) ?></span>
<?php if ($page * 12 < $total) { ?><a href="<?= e(url('products.index', ['page' => $page + 1, 'q' => $q])) ?>">Next →</a><?php } ?></nav>