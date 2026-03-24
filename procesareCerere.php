<?php
session_start();

if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit; 
}

require "db1.php"; 

if (!isset($conn)) { die("Eroare critică: Baza de date nu a fost încărcată."); }


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $user_id = $_SESSION['user_id'];


    $nume = $_POST['nume'] ?? '';
    $facultate = $_POST['facultate'] ?? '';
    $medie = $_POST['medie'] ?? '';
    $cnp = $_POST['cnp'] ?? '';
    $email = $_POST['email'] ?? '';
    $anstd = $_POST['anstd'] ?? '';
    $num = $_POST['num'] ?? ''; 


    $sql = "INSERT INTO cereri_pre_cazare (user_id, nume, facultate, medie, cnp, email, anstd, caz_special) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Eroare SQL: " . $conn->error);
    }

   
    $stmt->bind_param("isssssss", $user_id, $nume, $facultate, $medie, $cnp, $email, $anstd, $num);

    if ($stmt->execute()) {

        header("Location: cereriCazari.php?msg=success");
        exit();
    } else {
        echo "Eroare la salvare: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>