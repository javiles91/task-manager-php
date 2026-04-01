<?php

session_start();



require_once 'C:/xampp/htdocs/taskflow/config.php';
require_once ROOT_PATH . '/src/Core/Router.php';
require_once ROOT_PATH . '/src/Core/Request.php';
require_once ROOT_PATH . '/src/Core/Storage.php';
require_once ROOT_PATH . '/src/Models/User.php';
require_once ROOT_PATH . '/src/Models/Task.php';
require_once ROOT_PATH . '/src/Controllers/AuthController.php';
require_once ROOT_PATH . '/src/Controllers/TaskController.php';
require_once ROOT_PATH . '/src/Controllers/ApiController.php';

$router = new Router();

// Auth routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Task routes
$router->get('/', [TaskController::class, 'index']);
$router->get('/tasks', [TaskController::class, 'index']);
$router->get('/tasks/create', [TaskController::class, 'create']);
$router->post('/tasks', [TaskController::class, 'store']);
$router->get('/tasks/edit/([a-z0-9-]+)', [TaskController::class, 'edit']);
$router->post('/tasks/update/([a-z0-9-]+)', [TaskController::class, 'update']);
$router->post('/tasks/delete/([a-z0-9-]+)', [TaskController::class, 'delete']);
$router->post('/tasks/remove-attachment/([a-z0-9-]+)', [TaskController::class, 'removeAttachment']);

// API routes
$router->get('/api/tasks', [ApiController::class, 'index']);
$router->get('/api/tasks/([a-z0-9-]+)', [ApiController::class, 'show']);
$router->post('/api/tasks', [ApiController::class, 'store']);
$router->put('/api/tasks/([a-z0-9-]+)', [ApiController::class, 'update']);
$router->delete('/api/tasks/([a-z0-9-]+)', [ApiController::class, 'destroy']);

$router->dispatch();
