<?php

require __DIR__ . "/../config/db.php";

//to reset sql students table
//$db->exec("DROP TABLE IF EXISTS students;");

//users table
$db->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE,
    password TEXT,
    role TEXT
);
");

//students table
$db->exec("
CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_no TEXT UNIQUE,
    fullname TEXT NOT NULL,
    gender TEXT,
    dob TEXT,
    grade TEXT,
    parent_name TEXT,
    phone TEXT,
    address TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
");

//PAYMENTS TABLE
$db->exec("
CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id INTEGER,
    amount REAL,
    term TEXT,
    payment_date TEXT,
    description TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(student_id) REFERENCES students(id)
);
");

//RESULTS TABLE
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

echo "Database ready";
