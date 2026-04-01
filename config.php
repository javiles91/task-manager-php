<?php

define('ROOT_PATH', 'C:/xampp/htdocs/taskflow');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOADS_PATH', STORAGE_PATH . '/uploads');
define('USERS_FILE', STORAGE_PATH . '/users.json');
define('TASKS_FILE', STORAGE_PATH . '/tasks.json');
define('APP_NAME', 'TaskFlow');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'txt', 'doc', 'docx']);
define('BASE_URL', '/taskflow/public');