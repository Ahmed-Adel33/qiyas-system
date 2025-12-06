<?php
echo json_encode([
    "message" => "Requirements System API is running",
    "endpoints" => [
        "/api/users.php",
        "/api/tasks.php",
        "/api/files.php",
        "/api/task_files.php",
        "/api/task_comments.php",
        "/api/logs.php"
    ]
]);
?>
