<?php
// localhost:8000/ase243ert567/dbAlter.php?chkval=MK27ksfiklwVnHuzi0rDYEm2TzcFaJUJ
if ($_GET['chkval'] != "MK27ksfiklwVnHuzi0rDYEm2TzcFaJUJ") {
    die("You are not authorized to view this page.");
}

include_once('../db.php');

// SQL to create table (SQLite syntax)
$database->query("CREATE TABLE IF NOT EXISTS user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL,
    name TEXT NOT NULL,
    mobile TEXT NOT NULL,
    permission INTEGER NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

if ($database->count("user", ["username" => "admin"]) <= 0) {
    // SQL to insert data   
    $database->insert("user", [
        "username" => "admin",
        "password" => password_hash("admin", PASSWORD_DEFAULT),
        "name" => "Admin",
        "mobile" => "1234567890",
        "permission" => 1
    ]);
}

// SQL to create customer table (SQLite syntax)
$database->query("CREATE TABLE IF NOT EXISTS customer (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    phone TEXT NOT NULL,
    address TEXT NOT NULL,
    openingBalance REAL DEFAULT 0.00,
    balance REAL NOT NULL DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// SQL to create invoice table (SQLite syntax)
$database->query("CREATE TABLE IF NOT EXISTS invoice (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL,
    customerName TEXT NOT NULL,
    invoiceNumber TEXT NOT NULL,
    invoiceDate TEXT NOT NULL,
    qty REAL NOT NULL,
    amount REAL NOT NULL,
    total REAL NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer(id)
)");

// SQL to create receipt table (SQLite syntax)
$database->query("CREATE TABLE IF NOT EXISTS receipt (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL,
    customerName TEXT NOT NULL,
    receiptNumber TEXT NOT NULL,
    receiptDate TEXT NOT NULL,
    amount REAL NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer(id)
)");

echo "Database altered successfully!";
