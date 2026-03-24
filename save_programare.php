<?php
session_start();

if (empty($_SESSION["user_id"])) {
  header("Location: login.php");
  exit;
}
require "db1.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $_POST['nume'];
    $complex = $_POST['complex'];
    $camin = $_POST['camin'];
    $etaj = $_POST['etaj'];
    $nr_masina = $_POST['nr-masina'];
    $data_programare = $_POST['data-programare'];
    $ora_programare = $_POST['ora-programare'];

    $stmt = $conn->prepare("INSERT INTO programari (nume, complex, camin, etaj, nr_masina, data_programare, ora_programare) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssiiss", $nume, $complex, $camin, $etaj, $nr_masina, $data_programare, $ora_programare);

    if ($stmt->execute()) {
        echo "Programarea a fost salvată cu succes!";
    } else {
        echo "Eroare: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    header('Location:program.php');
}
?>
