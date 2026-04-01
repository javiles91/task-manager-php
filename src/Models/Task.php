<?php

class Task {
    public static function all(): array {
        return Storage::read(TASKS_FILE);
    }

    public static function forUser(string $userId): array {
        return array_values(array_filter(self::all(), fn($t) => $t['user_id'] === $userId));
    }

    public static function find(string $id): ?array {
        foreach (self::all() as $task) {
            if ($task['id'] === $id) return $task;
        }
        return null;
    }

    public static function create(array $data): array {
        $tasks = self::all();
        $task = [
            'id'          => Storage::generateId(),
            'user_id'     => $data['user_id'],
            'title'       => $data['title'],
            'description' => $data['description'] ?? '',
            'status'      => $data['status'] ?? 'pending',
            'priority'    => $data['priority'] ?? 'medium',
            'due_date'    => $data['due_date'] ?? null,
            'attachment'  => $data['attachment'] ?? null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
        $tasks[] = $task;
        Storage::write(TASKS_FILE, $tasks);
        return $task;
    }

    public static function update(string $id, array $data): ?array {
        $tasks = self::all();
        foreach ($tasks as &$task) {
            if ($task['id'] === $id) {
                $task['title']       = $data['title'] ?? $task['title'];
                $task['description'] = $data['description'] ?? $task['description'];
                $task['status']      = $data['status'] ?? $task['status'];
                $task['priority']    = $data['priority'] ?? $task['priority'];
                $task['due_date']    = $data['due_date'] ?? $task['due_date'];
                if (!empty($data['attachment'])) {
                    $task['attachment'] = $data['attachment'];
                }
                $task['updated_at'] = date('Y-m-d H:i:s');
                Storage::write(TASKS_FILE, $tasks);
                return $task;
            }
        }
        return null;
    }

    public static function delete(string $id): bool {
        $tasks = self::all();
        $filtered = array_values(array_filter($tasks, fn($t) => $t['id'] !== $id));
        if (count($filtered) === count($tasks)) return false;
        return Storage::write(TASKS_FILE, $filtered);
    }

    public static function filterForUser(string $userId, string $status = 'all'): array {
        $tasks = self::forUser($userId);
        if ($status !== 'all') {
            $tasks = array_values(array_filter($tasks, fn($t) => $t['status'] === $status));
        }
        usort($tasks, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
        return $tasks;
    }
}
