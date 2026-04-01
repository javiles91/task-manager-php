<?php

class User {
    public static function all(): array {
        return Storage::read(USERS_FILE);
    }

    public static function find(string $id): ?array {
        $users = self::all();
        foreach ($users as $user) {
            if ($user['id'] === $id) return $user;
        }
        return null;
    }

    public static function findByEmail(string $email): ?array {
        $users = self::all();
        foreach ($users as $user) {
            if ($user['email'] === $email) return $user;
        }
        return null;
    }

    public static function findByToken(string $token): ?array {
        $users = self::all();
        foreach ($users as $user) {
            if (($user['api_token'] ?? '') === $token) return $user;
        }
        return null;
    }

    public static function create(string $name, string $email, string $password): array {
        $users = self::all();
        $user = [
            'id'        => Storage::generateId(),
            'name'      => $name,
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_BCRYPT),
            'api_token' => bin2hex(random_bytes(32)),
            'created_at'=> date('Y-m-d H:i:s'),
        ];
        $users[] = $user;
        Storage::write(USERS_FILE, $users);
        return $user;
    }

    public static function verify(string $email, string $password): ?array {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public static function emailExists(string $email): bool {
        return self::findByEmail($email) !== null;
    }
}
