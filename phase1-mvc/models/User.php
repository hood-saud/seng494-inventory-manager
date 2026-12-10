<?php

class User extends Model
{
    public function authenticate(string $email, string $password): array|false
    {
        $user = $this->run('SELECT *, (locked_until > UTC_TIMESTAMP()) AS is_locked FROM users WHERE email=:email', ['email' => $email])->fetch();
        if (! $user) {
            password_verify($password, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');

            return false;
        }
        if ($user['is_locked']) {
            return false;
        }
        if (! password_verify($password, $user['password_hash'])) {
            if ($user['locked_until'] !== null) {
                $this->run('UPDATE users SET failed_attempts=0,locked_until=NULL WHERE id=:id', ['id' => $user['id']]);
            }
            $this->run('UPDATE users SET failed_attempts=failed_attempts+1 WHERE id=:id', ['id' => $user['id']]);
            $this->run('UPDATE users SET locked_until=DATE_ADD(UTC_TIMESTAMP(),INTERVAL 60 SECOND) WHERE id=:id AND failed_attempts>=5', ['id' => $user['id']]);

            return false;
        }
        $this->run('UPDATE users SET failed_attempts=0,locked_until=NULL WHERE id=:id', ['id' => $user['id']]);

        return ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']];
    }
}
