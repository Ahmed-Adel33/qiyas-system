<?php
require '../config.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT id, name, email, role, created_at FROM users");
        $rows = [];
        while($row = $res->fetch_assoc()){ $rows[] = $row; }
        echo json_encode($rows);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $conn->real_escape_string($data['name']);
        $email = $conn->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $role = $data['role'] ?? 'user';
        $conn->query("INSERT INTO users (name, email, password, role, created_at)
                      VALUES ('$name','$email','$password','$role',NOW())");
        echo json_encode(["success" => true]);
        break;

    default:
        echo json_encode(["error" => "Method not allowed"]);
}
?>
