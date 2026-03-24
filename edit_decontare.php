<?php
session_start();
require "db1.php"; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: inregistrariDecontare.php");
    exit();
}

$id_inregistrare = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $seria = $_POST['seriaAbonament'];
    $ruta = $_POST['rutaAbonament'];
    $tip = $_POST['tipAbonament'];
    $data = $_POST['dataPerioada'];
    $valoare = $_POST['valoare'];

    $sql = "UPDATE decontari SET 
            seriaAbonament = ?, 
            rutaAbonament = ?, 
            tipAbonament = ?, 
            dataPerioada = ?, 
            valoare = ? 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdi", $seria, $ruta, $tip, $data, $valoare, $id_inregistrare);

    if ($stmt->execute()) {
        header("Location: inregistrariDecontare.php?msg=editat");
        exit();
    } else {
        $error = "Eroare la actualizare: " . $conn->error;
    }
}

$sql_select = "SELECT * FROM decontari WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id_inregistrare);
$stmt_select->execute();
$result = $stmt_select->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Înregistrarea nu a fost găsită.");
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Editare Decontare</title>
    <link rel="stylesheet" href="UNITBV.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="scroll.js"></script>
</head>

<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        <div class="mainimg">
            <img src="Imagini/Troleibuze-RATBV-linia-2-1536x1021-621350858.jpg" style="filter: brightness(40%);">
        </div>

        <div class="tableContainer">
            <h1>Editează Înregistrarea #<?php echo $id_inregistrare; ?></h1>

            <?php if (isset($error)): ?>
                <p style="color: red; text-align: center; background: white; padding: 10px; border-radius: 5px;">
                    <?php echo $error; ?>
                </p>
            <?php endif; ?>

            <table>
                <form method="POST">
                    <thead>
                        <tr>
                            <th>Seria Abonament</th>
                            <th>Ruta Abonament</th>
                            <th>Tip Abonament</th>
                            <th>Dată</th>
                            <th>Valoare (lei)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="text" name="seriaAbonament" 
                                       value="<?php echo htmlspecialchars($row['seriaAbonament']); ?>" required>
                            </td>
                            
                            <td>
                                <input type="text" name="rutaAbonament" 
                                       value="<?php echo htmlspecialchars($row['rutaAbonament']); ?>" required>
                            </td>
                            
                            <td>
                                <select name="tipAbonament" style="width: 90%; margin: 0 auto; display: block; height: 35px;">
                                    <option value="RATBV" <?php if($row['tipAbonament'] == 'RATBV') echo 'selected'; ?>>RATBV</option>
                                    <option value="Metropolitan" <?php if($row['tipAbonament'] == 'Metropolitan') echo 'selected'; ?>>Metropolitan</option>
                                    <option value="Extern" <?php if($row['tipAbonament'] == 'Extern') echo 'selected'; ?>>Extern</option>
                                    <option value="Bilet MaxiTaxi" <?php if($row['tipAbonament'] == 'Bilet MaxiTaxi') echo 'selected'; ?>>Bilet MaxiTaxi</option>
                                </select>
                            </td>
                            
                            <td>
                                <input type="date" name="dataPerioada" 
                                       value="<?php echo htmlspecialchars($row['dataPerioada']); ?>" required>
                            </td>
                            
                            <td>
                                <input type="number" step="0.01" name="valoare" 
                                       value="<?php echo htmlspecialchars($row['valoare']); ?>" required>
                            </td>
                        </tr>
                    </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="save-row">Salvează Modificările</button>
            </div>
            </form>

            <div style="text-align:center; margin-top:20px;">
                <a href="inregistrariDecontare.php" class="signin-btn" style="color:white; border-color:white; text-decoration: none;">Anulează</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>