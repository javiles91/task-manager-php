<?php

class Storage {
    public static function read(string $file): array {
        if (!file_exists($file)) {
            file_put_contents($file, '[]');
            return [];
        }
        $content = file_get_contents($file);
        return json_decode($content, true) ?? [];
    }

    public static function write(string $file, array $data): bool {
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT)) !== false;
    }

    public static function generateId(): string {
        return bin2hex(random_bytes(8));
    }
}
