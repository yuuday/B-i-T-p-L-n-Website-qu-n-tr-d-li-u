<?php
require_once '../db.php';
require_once '../include/header.php';

$totalProducts = $mysqli->query("SELECT COUNT(*) AS count FROM products")->fetch_assoc()['count'];
$totalEmployees = $mysqli->query("SELECT COUNT(*) AS count FROM employees")->fetch_assoc()['count'];
$totalCustomers = $mysqli->query("SELECT COUNT(*) AS count FROM customers")->fetch_assoc()['count'];
