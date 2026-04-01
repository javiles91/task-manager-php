<?php
session_start();
require_once 'C:/xampp/htdocs/taskflow/config.php';
require_once ROOT_PATH . '/src/Core/Storage.php';
require_once ROOT_PATH . '/src/Models/User.php';
require_once ROOT_PATH . '/src/Models/Task.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$filename = basename($_GET['f'] ?? '');
if (empty($filename)) {
    http_response_code(404);
    die('File not found.');
}

$filepath = UPLOADS_PATH . '/' . $filename;
if (!file_exists($filepath)) {
    http_response_code(404);
    die('File not found.');
}

// Verify the file belongs to the logged in user
$tasks = Task::forUser($_SESSION['user_id']);
$allowed = array_filter($tasks, fn($t) => ($t['attachment'] ?? '') === $filename);
if (empty($allowed)) {
    http_response_code(403);
    die('Access denied.');
}

$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$mimeTypes = [
    'pdf'  => 'application/pdf',
    'png'  => 'image/png',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif'  => 'image/gif',
    'txt'  => 'text/plain',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];

$mime = $mimeTypes[$ext] ?? 'application/octet-stream';

// Images and PDFs preview in browser, others force download
$imageExts = ['png', 'jpg', 'jpeg', 'gif'];
if (in_array($ext, $imageExts) || $ext === 'pdf') {
    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . $filename . '"');
} else {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
}

header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit;