<?php
session_start();
require "db1.php"; 

if (!isset($_SESSION['user_id'])) {
    die("Eroare: Trebuie să fii logat.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
   
    $seria = $_POST['seriaAbonament'];
    $ruta = $_POST['rutaAbonament'];
    $tip = $_POST['tipAbonament'];
    $data = $_POST['dataPerioada'];
    $valoare = $_POST['valoare'];

    $stmt = $conn->prepare("INSERT INTO decontari (user_id, seriaAbonament, rutaAbonament, tipAbonament, dataPerioada, valoare) VALUES (?, ?, ?, ?, ?, ?)");
    
    // 'issssd' -> i=int, s=string, d=decimal/double
    $stmt->bind_param("issssd", $user_id, $seria, $ruta, $tip, $data, $valoare);

    if ($stmt->execute()) {
        header("Location: inregistrariDecontare.php?success=1");
        exit();
    } else {
        echo "Eroare: " . $stmt->error;
    }
}
?>