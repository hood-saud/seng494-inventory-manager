<?php

class Supplier extends Model
{
    public function all(): array
    {
        return $this->run('SELECT * FROM suppliers ORDER BY name')->fetchAll();
    }

    public function withCounts(): array
    {
        return $this->run('SELECT s.*, (SELECT COUNT(*) FROM products p WHERE p.supplier_id=s.id) AS product_count FROM suppliers s ORDER BY s.name')->fetchAll();
    }

    public function find(int $id): array|false
    {
        return $this->run('SELECT * FROM suppliers WHERE id=:id', ['id' => $id])->fetch();
    }

    public function create(array $data): void
    {
        $this->run('INSERT INTO suppliers (name,email,phone) VALUES (:name,:email,:phone)', $data);
    }

    public function update(int $id, array $data): void
    {
        $this->run('UPDATE suppliers SET name=:name,email=:email,phone=:phone WHERE id=:id', $data + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM suppliers WHERE id=:id', ['id' => $id]);
    }

    public function validate(array $data): array
    {
        $errors = [];
        if (! valid_name($data['name'])) {
            $errors['name'] = 'Use 2–120 characters without control characters.';
        }
        if (strlen($data['email']) > 254 || ! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        $digits = preg_replace('/\D/', '', $data['phone']);
        if (strlen($data['phone']) > 25 || ! preg_match('/^\+?[0-9() .-]+$/D', $data['phone']) || strlen($digits) < 7 || strlen($digits) > 15) {
            $errors['phone'] = 'Enter a phone number with 7–15 digits.';
        }

        return $errors;
    }
}
