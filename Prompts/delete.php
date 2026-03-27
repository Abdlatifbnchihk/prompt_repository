<?php
session_start();
require '../db.php';

// 🔒 Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Auth/log in.php");
    exit;
}

// 🔹 Get id from URL
$id = $_GET['id'] ?? null;

// ❌ If no id → stop
if (!$id) {
    header("Location: index.php");
    exit;
}

// 🗑 Delete query
$stmt = $pdo->prepare("DELETE FROM prompts WHERE id = ?");
$stmt->execute([$id]);

// 🔁 Redirect
header("Location: index.php");
exit;