<?php

class Product extends Model
{
    private function searchFilter(string $search, ?int $supplierId): array
    {
        $where = ' WHERE (p.name LIKE :name OR p.sku LIKE :sku)';
        $values = ['name' => '%'.$search.'%', 'sku' => '%'.$search.'%'];

        if ($supplierId !== null) {
            $where .= ' AND p.supplier_id = :supplier_id';
            $values['supplier_id'] = $supplierId;
        }

        return [$where, $values];
    }

    public function page(int $page, string $search, ?int $supplierId = null): array
    {
        [$where, $values] = $this->searchFilter($search, $supplierId);
        $values['offset'] = ($page - 1) * 12;

        $sql = 'SELECT p.*, s.name AS supplier_name
                FROM products p JOIN suppliers s ON s.id = p.supplier_id'
             . $where . ' ORDER BY p.id DESC LIMIT 12 OFFSET :offset';

        return $this->run($sql, $values)->fetchAll();
    }

    public function count(string $search, ?int $supplierId = null): int
    {
        [$where, $values] = $this->searchFilter($search, $supplierId);
        $sql = 'SELECT COUNT(*) FROM products p' . $where;

        return (int) $this->run($sql, $values)->fetchColumn();
    }

    public function find(int $id): array|false
    {
        return $this->run('SELECT * FROM products WHERE id=:id', ['id' => $id])->fetch();
    }

    public function create(array $data): void
    {
        $this->run('INSERT INTO products (supplier_id,name,sku,description,price,quantity)
            VALUES (:supplier_id,:name,:sku,:description,:price,:quantity)', $data);
    }

    public function update(int $id, array $data): void
    {
        $this->run('UPDATE products SET supplier_id=:supplier_id,name=:name,sku=:sku,description=:description,
            price=:price,quantity=:quantity WHERE id=:id', $data + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM products WHERE id=:id', ['id' => $id]);
    }

    public function validate(array $data, ?int $id = null): array
    {
        $errors = [];
        if (! valid_name($data['name'])) {
            $errors['name'] = 'Use 2–120 characters without control characters.';
        }
        if (! preg_match('/^[A-Z0-9-]{3,30}$/D', $data['sku'])) {
            $errors['sku'] = 'Use 3–30 uppercase letters, digits or hyphens.';
        }
        if ($this->run('SELECT id FROM products WHERE sku=:sku AND id<>:id', ['sku' => $data['sku'], 'id' => $id ?? 0])->fetch()) {
            $errors['sku'] = 'This SKU is already in use.';
        }
        if (! preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $data['price'])) {
            $errors['price'] = 'Enter a non-negative price, up to 99999999.99.';
        }
        if (! preg_match('/^\d{1,7}$/D', $data['quantity']) || (int) $data['quantity'] > 1000000) {
            $errors['quantity'] = 'Enter a whole number from 0 to 1000000.';
        }
        if (! mb_check_encoding($data['description'], 'UTF-8') || mb_strlen($data['description']) > 2000) {
            $errors['description'] = 'Use at most 2000 characters.';
        }
        if (! ctype_digit($data['supplier_id']) || ! $this->run('SELECT id FROM suppliers WHERE id=:id', ['id' => $data['supplier_id']])->fetch()) {
            $errors['supplier_id'] = 'Choose an existing supplier.';
        }

        return $errors;
    }
}
