<?php
session_start();
require "db1.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

if ($role === 'admin') {
    $sql = "SELECT * FROM decontari";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT * FROM decontari WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $current_user_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Istoric Decontări</title>
    <link rel="stylesheet" href="UNITBV.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        <div class="mainimg">
            <img src="Imagini/Troleibuze-RATBV-linia-2-1536x1021-621350858.jpg" style="filter: brightness(50%);">
        </div>

        <div class="tableContainer">
            <h1>Registru Decontări</h1>
            
            <table>
                <thead>
                    <tr>
                        <th>Seria</th>
                        <th>Ruta</th>
                        <th>Tip</th>
                        <th>Data</th>
                        <th>Valoare</th>
                        <?php if ($role === 'admin'): ?>
                            <th>Acțiuni</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['seriaAbonament']); ?></td>
                            <td><?php echo htmlspecialchars($row['rutaAbonament']); ?></td>
                            <td><?php echo htmlspecialchars($row['tipAbonament']); ?></td>
                            <td><?php echo htmlspecialchars($row['dataPerioada']); ?></td>
                            <td><?php echo htmlspecialchars($row['valoare']); ?> lei</td>
                            
                            <?php if ($role === 'admin'): ?>
                                <td>
                                    <a href="edit_decontare.php?id=<?php echo $row['id']; ?>" class="action-btn edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="delete_decontare.php?id=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Ștergi?');"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
             <div style="text-align:center; margin-top:20px;">
                <a href="<?php echo ($role === 'admin') ? 'admin.php' : 'decontare.php'; ?>" class="signin-btn" style="color:white; border-color:white;">Înapoi</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>