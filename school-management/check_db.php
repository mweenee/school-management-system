<?php

require "config/db.php";

echo "<h2>Database Tables</h2>";

$tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $table) {

    echo "<h3>" . htmlspecialchars($table) . "</h3>";

    $stmt = $db->query("DESCRIBE `$table`");

    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";
}