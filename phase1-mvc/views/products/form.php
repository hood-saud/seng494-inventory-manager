<div class="page-heading"><div><p class="eyebrow">PRODUCT DETAILS</p><h1><?= e($title) ?></h1></div><a href="<?= e(url('products.index')) ?>">Back to products</a></div>
<section class="panel form-panel"><?php if (! $suppliers) { ?><div class="notice">Create a supplier before adding products. <a href="<?= e(url('suppliers.create')) ?>">Add supplier</a></div><?php } ?>
<form method="post" action="<?= e(url($id ? 'products.update' : 'products.store', $id ? ['id' => $id] : [])) ?>">
<?= csrf_field() ?><div class="form-grid">
<?php foreach (['name' => 'Product name', 'sku' => 'SKU', 'price' => 'Price (SAR)', 'quantity' => 'Quantity'] as $field => $label) { ?>
<div><label for="<?= e($field) ?>"><?= e($label) ?></label><input id="<?= e($field) ?>" name="<?= e($field) ?>" value="<?= e($product[$field]) ?>" required <?= in_array($field, ['price', 'quantity']) ? 'inputmode="decimal"' : '' ?> <?php if (isset($errors[$field])) { ?>aria-invalid="true" aria-describedby="<?= e($field) ?>-error"<?php } ?>>
<?php if (isset($errors[$field])) { ?><p class="field-error" id="<?= e($field) ?>-error"><?= e($errors[$field]) ?></p><?php } ?></div><?php } ?>
</div><label for="supplier_id">Supplier</label><select id="supplier_id" name="supplier_id" required><option value="">Choose a supplier</option><?php foreach ($suppliers as $supplier) { ?><option value="<?= e($supplier['id']) ?>" <?= (string) $product['supplier_id'] === (string) $supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option><?php } ?></select>
<?php if (isset($errors['supplier_id'])) { ?><p class="field-error"><?= e($errors['supplier_id']) ?></p><?php } ?>
<label for="description">Description <span class="muted">(optional)</span></label><textarea id="description" name="description" rows="4" maxlength="2000"><?= e($product['description']) ?></textarea>
<?php if (isset($errors['description'])) { ?><p class="field-error"><?= e($errors['description']) ?></p><?php } ?>
<div class="form-actions"><button class="button">Save product</button><a href="<?= e(url('products.index')) ?>">Cancel</a></div></form></section>