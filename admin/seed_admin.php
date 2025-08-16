<?php
require_once __DIR__ . '/../config/db.php';
$name = 'Admin';
$email = 'admin@example.com';
$pass = 'admin123';
$hash = password_hash($pass, PASSWORD_BCRYPT);
$stmt = $mysqli->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");
$stmt->bind_param("sss", $name, $email, $hash);
if ($stmt->execute()) {
  echo "Admin created. Email: admin@example.com Password: admin123";
} else {
  echo "Failed to create admin (maybe exists).";
}
