<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cămine UNITBV | Admin Control</title>
    <link rel="icon" type="image/x-icon" href="Imagini/icoUni.png" />
    <link rel="stylesheet" href="UNITBV.css" />
    <script src="scroll.js"></script>
</head>

<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        
        <div class="mainimg">
            <img src="Imagini/camine.png" alt="Admin Background" style="filter: brightness(60%);">
        </div>

        <div class="tableContainer" id="adminPanel">
            <h1>Panou Administrare</h1>
            
            <p style="text-align: center; color: white; font-size: 18px; margin-bottom: 30px;">
                Salut, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>! Ce dorești să gestionezi astăzi?
            </p>

            <div class="admin-links">
                <a href="cazari.php" class="admin-btn">
                    <span class="icon">🛏️</span> Cereri de Precazare
                </a>
                
                <a href="programari.php" class="admin-btn">
                    <span class="icon">🧼</span> Tabel Programări Spălătorie
                </a>
                
                <a href="inregistrariDecontare.php" class="admin-btn">
                    <span class="icon">🚌</span> Registru Decontări
                </a>

                </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    
    <script>
    </script>
</body>
</html>