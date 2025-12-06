<?php
require '../config.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $task_id = $_GET['task_id'] ?? null;
        $sql = "SELECT * FROM task_comments";
        if($task_id) $sql .= " WHERE task_id=$task_id";
        $res = $conn->query($sql);
        $rows = [];
        while($r = $res->fetch_assoc()){ $rows[] = $r; }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $task_id = intval($data['task_id']);
        $step_name = $conn->real_escape_string($data['step_name']);
        $comment = $conn->real_escape_string($data['comment']);
        $conn->query("INSERT INTO task_comments (task_id,step_name,comment,created_at)
                      VALUES ($task_id,'$step_name','$comment',NOW())");
        echo json_encode(["success" => true]);
        break;
}
?>
