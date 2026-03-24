<?php
session_start();
require "db1.php"; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM programari WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: programari.php?msg=sters");
    } else {
        echo "Eroare: " . $conn->error;
    }
} else {
    header("Location: programari.php");
}
?>