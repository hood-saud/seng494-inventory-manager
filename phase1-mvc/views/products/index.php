<?php
$selectedSupplier = (string) ($supplierId ?? '');
$filters = ['q' => $q, 'supplier_id' => $selectedSupplier];
$totalPages = max(1, (int) ceil($total / 12));
$canManage = is_admin();
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">INVENTORY</p>
        <h1>Products</h1>
        <p class="muted"><?= e($total) ?> products found</p>
    </div>

    <?php if ($canManage) { ?>
        <a class="button" href="<?= e(url('products.create')) ?>">+ Add product</a>
    <?php } ?>
</div>

<form class="toolbar" method="get" action="index.php">
    <input type="hidden" name="route" value="products.index">

    <label class="sr-only" for="q">Search products</label>
    <input
        id="q"
        name="q"
        maxlength="100"
        value="<?= e($q) ?>"
        placeholder="Search product name or SKU"
    >

    <label for="supplier_id">Supplier</label>
    <select id="supplier_id" name="supplier_id">
        <option value="">All suppliers</option>

        <?php foreach ($suppliers as $supplier) { ?>
            <option
                value="<?= e($supplier['id']) ?>"
                <?= (string) $supplier['id'] === $selectedSupplier ? 'selected' : '' ?>
            >
                <?= e($supplier['name']) ?>
            </option>
        <?php } ?>
    </select>

    <button class="button secondary" type="submit">Search</button>
</form>

<div class="panel table-panel">
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Supplier</th>
                <th>Price (SAR)</th>
                <th>Stock</th>
                <?php if ($canManage) { ?>
                    <th>Actions</th>
                <?php } ?>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($products as $product) { ?>
                <tr>
                    <td>
                        <strong><?= e($product['name']) ?></strong>
                        <small><?= e($product['sku']) ?></small>
                    </td>
                    <td><?= e($product['supplier_name']) ?></td>
                    <td><?= e(number_format((float) $product['price'], 2)) ?></td>
                    <td>
                        <span class="badge <?= $product['quantity'] <= 5 ? 'warning' : 'good' ?>">
                            <?= e($product['quantity']) ?> in stock
                        </span>
                    </td>

                    <?php if ($canManage) { ?>
                        <td class="actions">
                            <a href="<?= e(url('products.edit', ['id' => $product['id']])) ?>">
                                Edit
                            </a>
                            <a class="danger-link"
                               href="<?= e(url('products.confirmDelete', ['id' => $product['id']])) ?>">
                                Delete
                            </a>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>

            <?php if (!$products) { ?>
                <tr>
                    <td colspan="<?= $canManage ? 5 : 4 ?>" class="empty">
                        No products found.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<nav class="pagination" aria-label="Product pages">
    <?php if ($page > 1) { ?>
        <a href="<?= e(url('products.index', ['page' => $page - 1] + $filters)) ?>">
            ← Previous
        </a>
    <?php } ?>

    <span>Page <?= e($page) ?> of <?= e($totalPages) ?></span>

    <?php if ($page < $totalPages) { ?>
        <a href="<?= e(url('products.index', ['page' => $page + 1] + $filters)) ?>">
            Next →
        </a>
    <?php } ?>
</nav>