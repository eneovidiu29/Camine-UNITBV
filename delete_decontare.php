<?php
session_start();
require "db1.php"; 


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
   
    $stmt = $conn->prepare("DELETE FROM decontari WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
     
        header("Location: inregistrariDecontare.php?msg=sters");
    } else {
        echo "Eroare la ștergere: " . $conn->error;
    }
} else {
    header("Location: inregistrariDecontare.php");
}
?>