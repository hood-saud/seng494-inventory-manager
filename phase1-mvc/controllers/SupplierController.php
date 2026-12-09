<?php

class SupplierController
{
    private Supplier $suppliers;

    public function __construct(PDO $db)
    {
        $this->suppliers = new Supplier($db);
    }

    public function index(): void
    {
        render('suppliers/index', ['title' => 'Suppliers', 'suppliers' => $this->suppliers->withCounts()]);
    }

    public function create(): void
    {
        $this->form(['name' => '', 'email' => '', 'phone' => '']);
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
        return $this->suppliers->find($id) ?: fail(404, 'Supplier not found.');
    }

    private function form(array $supplier, array $errors = [], ?int $id = null): void
    {
        render('suppliers/form', compact('supplier', 'errors', 'id') + ['title' => $id ? 'Edit supplier' : 'Add supplier']);
    }

    private function save(?int $id = null): void
    {
        $data = [];
        foreach (['name', 'email', 'phone'] as $field) {
            $data[$field] = text_input($field, $_POST);
        }
        $errors = $this->suppliers->validate($data);
        if ($errors) {
            http_response_code(422);
            $this->form($data, $errors, $id);

            return;
        }
        $id ? $this->suppliers->update($id, $data) : $this->suppliers->create($data);
        $_SESSION['success'] = $id ? 'Supplier updated.' : 'Supplier added.';
        redirect('suppliers.index');
    }

    public function confirmDelete(): void
    {
        $supplier = $this->find(record_id());
        render('confirm-delete', ['title' => 'Delete supplier', 'name' => $supplier['name'], 'action' => url('suppliers.delete', ['id' => $supplier['id']]), 'back' => url('suppliers.index')]);
    }

    public function delete(): void
    {
        $id = record_id();
        $this->find($id);
        try {
            $this->suppliers->delete($id);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            fail(409, 'This supplier has products. Reassign or delete those products first.');
        }
        $_SESSION['success'] = 'Supplier deleted.';
        redirect('suppliers.index');
    }
}
