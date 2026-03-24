<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
require "db1.php"; 
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cămine UNITBV | Admin Cazări</title>
    <link rel="stylesheet" href="UNITBV.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        <div class="mainimg">
            <img src="Imagini/cam.png" style="filter: brightness(50%);">
        </div>

        <div class="tableContainer" id="preCazare2">
            <h1>Cereri de Precazare</h1>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'sters'): ?>
                <div class="success-message">Înregistrare ștearsă cu succes!</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
                <div class="success-message">Date actualizate cu succes!</div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>Nume</th>
                        <th>Facultate</th>
                        <th>Medie</th>
                        <th>CNP</th>
                        <th>E-mail</th>
                        <th>An</th>
                        <th>Caz special</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                  
                    $query = "SELECT * FROM cereri_pre_cazare ORDER BY medie DESC, nume ASC";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['nume']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['facultate']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['medie']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['cnp']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['anstd']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['caz_special']) . "</td>";
                            
                        
                            echo "<td>
                                    <a href='edit_cazare.php?id=" . $row['id'] . "' class='action-btn edit' title='Editează'>
                                        <i class='fa-solid fa-pen'></i>
                                    </a>
                                    <a href='delete_cazare.php?id=" . $row['id'] . "' class='action-btn delete' title='Șterge' onclick=\"return confirm('Sigur vrei să ștergi cererea lui " . htmlspecialchars($row['nume']) . "?');\">
                                        <i class='fa-solid fa-trash'></i>
                                    </a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>Nu există cereri înregistrate.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="admin.php" class="signin-btn" style="color:white; border-color:white;">Înapoi la Panou</a>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>