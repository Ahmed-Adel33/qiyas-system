<?php
require '../config.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT l.*, u.name as user_name FROM logs l 
                             LEFT JOIN users u ON l.user_id=u.id 
                             ORDER BY created_at DESC");
        $rows = [];
        while($r = $res->fetch_assoc()){ $rows[] = $r; }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $user_id = intval($data['user_id']);
        $action = $conn->real_escape_string($data['action']);
        $conn->query("INSERT INTO logs (user_id,action,created_at) VALUES ($user_id,'$action',NOW())");
        echo json_encode(["success" => true]);
        break;
}
?>
