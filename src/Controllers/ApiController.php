<?php

class ApiController {
    private function json(mixed $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    private function requireToken(): array {
        $token = Request::bearerToken();
        if (!$token) {
            $this->json(['error' => 'Missing Authorization token.'], 401);
        }
        $user = User::findByToken($token);
        if (!$user) {
            $this->json(['error' => 'Invalid token.'], 401);
        }
        return $user;
    }

    public function index(): void {
        $user   = $this->requireToken();
        $status = $_GET['status'] ?? 'all';
        $tasks  = Task::filterForUser($user['id'], $status);
        $this->json(['tasks' => $tasks, 'count' => count($tasks)]);
    }

    public function show(string $id): void {
        $user = $this->requireToken();
        $task = Task::find($id);
        if (!$task || $task['user_id'] !== $user['id']) {
            $this->json(['error' => 'Task not found.'], 404);
        }
        $this->json(['task' => $task]);
    }

    public function store(): void {
        $user = $this->requireToken();
        $data = Request::json();

        if (empty($data['title'])) {
            $this->json(['error' => 'Title is required.'], 422);
        }

        $task = Task::create([
            'user_id'     => $user['id'],
            'title'       => $data['title'],
            'description' => $data['description'] ?? '',
            'status'      => $data['status'] ?? 'pending',
            'priority'    => $data['priority'] ?? 'medium',
            'due_date'    => $data['due_date'] ?? null,
        ]);

        $this->json(['task' => $task, 'message' => 'Task created.'], 201);
    }

    public function update(string $id): void {
        $user = $this->requireToken();
        $task = Task::find($id);
        if (!$task || $task['user_id'] !== $user['id']) {
            $this->json(['error' => 'Task not found.'], 404);
        }

        $data    = Request::json();
        $updated = Task::update($id, $data);
        $this->json(['task' => $updated, 'message' => 'Task updated.']);
    }

    public function destroy(string $id): void {
        $user = $this->requireToken();
        $task = Task::find($id);
        if (!$task || $task['user_id'] !== $user['id']) {
            $this->json(['error' => 'Task not found.'], 404);
        }
        Task::delete($id);
        $this->json(['message' => 'Task deleted.']);
    }
}
