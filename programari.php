<?php
session_start();
require "db1.php"; 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'] ?? 'student';


$sql = "SELECT * FROM programari ORDER BY data_programare DESC, ora_programare ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Tabel Programări</title>
    <link rel="stylesheet" href="UNITBV.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        <div class="mainimg">
            <img src="Imagini/masini.jpg" style="filter: brightness(50%);">
        </div>

        <div class="tableContainer">
            <h1>Programări Spălătorie</h1>
            
            <table>
                <thead>
                    <tr>
                        <th>Nume</th>
                        <th>Complex</th>
                        <th>Cămin</th>
                        <th>Etaj</th>
                        <th>Mașina</th>
                        <th>Data</th>
                        <th>Ora</th>
                        <?php if ($role === 'admin'): ?>
                            <th>Admin</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nume']); ?></td>
                            <td><?php echo htmlspecialchars($row['complex']); ?></td>
                            <td><?php echo htmlspecialchars($row['camin']); ?></td>
                            <td><?php echo htmlspecialchars($row['etaj']); ?></td>
                            <td><?php echo htmlspecialchars($row['nr_masina']); ?></td>
                            <td><?php echo htmlspecialchars($row['data_programare']); ?></td>
                            <td><?php echo htmlspecialchars($row['ora_programare']); ?></td>
                            
                            <?php if ($role === 'admin'): ?>
                                <td>
                                    <a href="edit_programare.php?id=<?php echo $row['id']; ?>" class="action-btn edit" title="Editează">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="delete_programare.php?id=<?php echo $row['id']; ?>" class="action-btn delete" title="Șterge" onclick="return confirm('Ștergi programarea?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="<?php echo ($role === 'admin') ? 'admin.php' : 'program.php'; ?>" class="signin-btn" style="color:white; border-color:white;">Înapoi</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>