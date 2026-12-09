<?php
require "../config/db.php";

$db->exec("
CREATE TABLE IF NOT EXISTS results (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id INTEGER,
    subject TEXT,
    score INTEGER,
    term TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
");

echo "Results table created successfully";