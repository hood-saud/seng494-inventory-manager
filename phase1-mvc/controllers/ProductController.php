<?php

class ProductController
{
    private Product $products;

    private Supplier $suppliers;

    public function __construct(PDO $db)
    {
        $this->products = new Product($db);
        $this->suppliers = new Supplier($db);
    }

    public function index(): void
    {
        $page = page_number();
        $q = text_input('q', $_GET);
        if (mb_strlen($q) > 100) {
            fail(400, 'Search is limited to 100 characters.');
        }

        $supplierId = null;
        $supplierInput = text_input('supplier_id', $_GET);
        if ($supplierInput !== '') {
            $supplierId = filter_var($supplierInput, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 4294967295],
            ]);
            if ($supplierId === false) {
                fail(400, 'Invalid supplier ID.');
            }
        }

        render('products/index', [
            'title' => 'Products',
            'products' => $this->products->page($page, $q, $supplierId),
            'total' => $this->products->count($q, $supplierId),
            'page' => $page,
            'q' => $q,
            'suppliers' => $this->suppliers->all(),
            'supplierId' => $supplierId,
        ]);
    }

    public function create(): void
    {
        $this->form(['name' => '', 'sku' => '', 'description' => '', 'price' => '', 'quantity' => '0', 'supplier_id' => '']);
    }

    public function store(): void
    {
        $this->save();
    }

    public function edit(): void
    {
        $id = record_id();
        $this->form($this->find($id), [], $id);
    }

    public function update(): void
    {
        $id = record_id();
        $this->find($id);
        $this->save($id);
    }

    private function find(int $id): array
    {
        return $this->products->find($id) ?: fail(404, 'Product not found.');
    }

    private function form(array $product, array $errors = [], ?int $id = null): void
    {
        render('products/form', compact('product', 'errors', 'id') + ['title' => $id ? 'Edit product' : 'Add product', 'suppliers' => $this->suppliers->all()]);
    }

    private function save(?int $id = null): void
    {
        $data = [];
        foreach (['name', 'sku', 'description', 'price', 'quantity', 'supplier_id'] as $field) {
            $data[$field] = text_input($field, $_POST);
        }
        $errors = $this->products->validate($data, $id);
        if (! $errors) {
            try {
                $id ? $this->products->update($id, $data) : $this->products->create($data);
                $_SESSION['success'] = $id ? 'Product updated.' : 'Product added.';
                redirect('products.index');
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23000') {
                    throw $exception;
                }
                $errors['sku'] = 'The SKU is already used, or the selected supplier no longer exists.';
            }
        }
        http_response_code(422);
        $this->form($data, $errors, $id);
    }

    public function confirmDelete(): void
    {
        $product = $this->find(record_id());
        render('confirm-delete', ['title' => 'Delete product', 'name' => $product['name'], 'action' => url('products.delete', ['id' => $product['id']]), 'back' => url('products.index')]);
    }

    public function delete(): void
    {
        $id = record_id();
        $this->find($id);
        $this->products->delete($id);
        $_SESSION['success'] = 'Product deleted.';
        redirect('products.index');
    }
}
