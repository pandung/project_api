<?php
require "config.php";
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // GET → Ambil data (semua atau 1)
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $pdo->query("SELECT * FROM users");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($data);
        break;

    // POST → Tambah user
    case 'POST':
        $input = json_decode(file_get_contents("php://input"));
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([
            $input->username,
            $input->email,
            password_hash($input->password, PASSWORD_DEFAULT)
        ]);
        echo json_encode(["message" => "User created"]);
        break;

    // PUT → Update user
    case 'PUT':
        $input = json_decode(file_get_contents("php://input"));
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
        $stmt->execute([
            $input->username,
            $input->email,
            password_hash($input->password, PASSWORD_DEFAULT),
            $input->id
        ]);
        echo json_encode(["message" => "User updated"]);
        break;

    // DELETE → Hapus user
    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"));
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$input->id]);
        echo json_encode(["message" => "User deleted"]);
        break;

    default:
        echo json_encode(["message" => "Method not allowed"]);
        break;
}