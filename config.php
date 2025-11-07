<?php
$host = "localhost";
$dbname = "project_api"; // ganti jika nama database berbeda
$user = "root"; // jika MySQL kamu ada password silahkan isi
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}