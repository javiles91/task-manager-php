<?php

class TaskController {
    private function requireAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    private function handleUpload(): ?string {
        if (empty($_FILES['attachment']['name'])) return null;

        $file = $_FILES['attachment'];
        if ($file['error'] !== UPLOAD_ERR_OK) return null;

        if ($file['size'] > MAX_UPLOAD_SIZE) {
            $_SESSION['error'] = 'File too large (max 5MB).';
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_EXTENSIONS)) {
            $_SESSION['error'] = 'File type not allowed.';
            return null;
        }

        $filename = Storage::generateId() . '.' . $ext;
        $dest = UPLOADS_PATH . '/' . $filename;

        if (!is_dir(UPLOADS_PATH)) mkdir(UPLOADS_PATH, 0755, true);
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $filename;
        }
        return null;
    }

    public function index(): void {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        $status = $_GET['status'] ?? 'all';
        $tasks  = Task::filterForUser($userId, $status);
        $error  = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error'], $_SESSION['success']);
        require ROOT_PATH . '/src/Views/tasks/index.php';
    }

    public function create(): void {
        $this->requireAuth();
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require ROOT_PATH . '/src/Views/tasks/create.php';
    }

    public function store(): void {
        $this->requireAuth();
        $title = trim($_POST['title'] ?? '');
        if (empty($title)) {
            $_SESSION['error'] = 'Title is required.';
            header('Location: ' . BASE_URL . '/tasks/create');
            exit;
        }

        $attachment = $this->handleUpload();

        Task::create([
            'user_id'     => $_SESSION['user_id'],
            'title'       => $title,
            'description' => trim($_POST['description'] ?? ''),
            'status'      => $_POST['status'] ?? 'pending',
            'priority'    => $_POST['priority'] ?? 'medium',
            'due_date'    => $_POST['due_date'] ?? null,
            'attachment'  => $attachment,
        ]);

        $_SESSION['success'] = 'Task created!';
        header('Location: ' . BASE_URL . '/tasks');
        exit;
    }

    public function edit(string $id): void {
        $this->requireAuth();
        $task = Task::find($id);
        if (!$task || $task['user_id'] !== $_SESSION['user_id']) {
            header('Location: ' . BASE_URL . '/tasks');
            exit;
        }
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require ROOT_PATH . '/src/Views/tasks/edit.php';
    }

    public function update(string $id): void {
        $this->requireAuth();
        $task = Task::find($id);
        if (!$task || $task['user_id'] !== $_SESSION['user_id']) {
            header('Location: ' . BASE_URL . '/tasks');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        if (empty($title)) {
            $_SESSION['error'] = 'Title is required.';
            header('Location: ' . BASE_URL . '/tasks/edit/' . $id);
            exit;
        }

        $attachment = $this->handleUpload();

        Task::update($id, [
            'title'       => $title,
            'description' => trim($_POST['description'] ?? ''),
            'status'      => $_POST['status'] ?? 'pending',
            'priority'    => $_POST['priority'] ?? 'medium',
            'due_date'    => $_POST['due_date'] ?? null,
            'attachment'  => $attachment,
        ]);

        $_SESSION['success'] = 'Task updated!';
        header('Location: ' . BASE_URL . '/tasks');
        exit;
    }

    public function delete(string $id): void {
        $this->requireAuth();
        $task = Task::find($id);
        if ($task && $task['user_id'] === $_SESSION['user_id']) {
            // Delete attachment if exists
            if (!empty($task['attachment'])) {
                $file = UPLOADS_PATH . '/' . $task['attachment'];
                if (file_exists($file)) unlink($file);
            }
            Task::delete($id);
            $_SESSION['success'] = 'Task deleted.';
        }
        header('Location: ' . BASE_URL . '/tasks');
        exit;
    }

    public function removeAttachment(string $id): void {
    $this->requireAuth();
    $task = Task::find($id);
    if ($task && $task['user_id'] === $_SESSION['user_id']) {
        if (!empty($task['attachment'])) {
            $file = UPLOADS_PATH . '/' . $task['attachment'];
            if (file_exists($file)) unlink($file);
        }
        Task::update($id, ['attachment' => null]);
        $_SESSION['success'] = 'Attachment removed.';
    }
    header('Location: ' . BASE_URL . '/tasks/edit/' . $id);
    exit;
}
}
