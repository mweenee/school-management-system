<?php
require "../config/db.php";

$users = [
    ["admin", "admin123", "Admin"],
    ["teacher", "teacher123", "Teacher"],
    ["account", "account123", "Accountant"]
];

$stmt = $db->prepare("INSERT INTO users(username, password, role) VALUES (?, ?, ?)");

foreach ($users as $u) {
    $hashed = password_hash($u[1], PASSWORD_DEFAULT);
    $stmt->execute([$u[0], $hashed, $u[2]]);
}

echo "Users created successfully";