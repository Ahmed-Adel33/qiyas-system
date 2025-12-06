<?php
require '../config.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT * FROM files ORDER BY uploaded_at DESC");
        $files = [];
        while($r = $res->fetch_assoc()){ $files[] = $r; }
        echo json_encode($files);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $user_id = intval($data['user_id']);
        $file_name = $conn->real_escape_string($data['file_name']);
        $file_path = $conn->real_escape_string($data['file_path']);
        $status = $conn->real_escape_string($data['status']);
        $conn->query("INSERT INTO files (user_id,file_name,file_path,status,uploaded_at,updated_at)
                      VALUES ($user_id,'$file_name','$file_path','$status',NOW(),NOW())");
        echo json_encode(["success" => true]);
        break;
}
?>
