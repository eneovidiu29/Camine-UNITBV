<?php
session_start();
require "db1.php";

$email = trim($_POST["email"] ?? "");

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user) {
  $_SESSION["flash"] = "Nu există cont cu acest email.";
  header("Location: forgot.php");
  exit;
}

header("Location: forgot.php");
exit;
