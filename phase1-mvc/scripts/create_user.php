<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__.'/../core/Database.php';
try {
    $name = trim(readline('Name: '));
    $email = trim(readline('Email: '));
    $role = trim(readline('Role (admin/user): '));
    echo "Password input is visible. Use a private terminal.\n";
    $password = readline('Password (12–72 bytes): ');
    $confirm = readline('Confirm password: ');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || ! filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 254 || ! in_array($role, ['admin', 'user'], true)
        || strlen($password) < 12 || strlen($password) > 72 || preg_match('/[\x00-\x1f\x7f]/', $password) || $password !== $confirm) {
        throw new RuntimeException('Invalid input or passwords do not match.');
    }
    $db = Database::connect();
    $statement = $db->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (:name,:email,:password_hash,:role)');
    $statement->execute(['name' => $name, 'email' => $email, 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role]);
    echo "Account created.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "Setup failed. Check your input, unique email and database configuration.\n");
    exit(1);
}
