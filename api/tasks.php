<?php
require '../config.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
        $rows = [];
        while($row = $res->fetch_assoc()){ $rows[] = $row; }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $title = $conn->real_escape_string($data['title']);
        $status = $conn->real_escape_string($data['status']);
        $step = $conn->real_escape_string($data['current_step']);
        $conn->query("INSERT INTO tasks (title, status, created_at, current_step)
                      VALUES ('$title','$status',NOW(),'$step')");
        echo json_encode(["success" => true]);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $id = intval($data['id']);
        $status = $conn->real_escape_string($data['status']);
        $conn->query("UPDATE tasks SET status='$status' WHERE id=$id");
        echo json_encode(["success" => true]);
        break;
}
?>
