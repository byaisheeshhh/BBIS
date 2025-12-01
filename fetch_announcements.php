<?php
session_start();
include 'db_connect.php'; // MySQLi connection

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) exit(json_encode([]));

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1
