<?php
session_start();
require "db1.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: cazari.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume = $_POST['nume'];
    $facultate = $_POST['facultate'];
    $medie = $_POST['medie'];
    $cnp = $_POST['cnp'];
    $email = $_POST['email'];
    $anstd = $_POST['anstd'];
    $caz_special = $_POST['caz_special'];

    $sql = "UPDATE cereri_pre_cazare SET 
            nume=?, facultate=?, medie=?, cnp=?, email=?, anstd=?, caz_special=? 
            WHERE id=?";
            
    $stmt = $conn->prepare($sql);
    // "ssissssi" -> string, string, int/double(medie), string, string, string, string, int(id)
    $stmt->bind_param("ssissssi", $nume, $facultate, $medie, $cnp, $email, $anstd, $caz_special, $id);

    if ($stmt->execute()) {
        header("Location: cazari.php?msg=updated");
        exit();
    } else {
        $error = "Eroare la actualizare: " . $conn->error;
    }
}

$stmt = $conn->prepare("SELECT * FROM cereri_pre_cazare WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) die("Cererea nu există.");
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Editare Cazare</title>
    <link rel="stylesheet" href="UNITBV.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        <div class="mainimg">
            <img src="Imagini/cam.png" style="filter: brightness(40%);">
        </div>

        <div class="tableContainer">
            <h1>Editare Cerere #<?php echo $id; ?></h1>

            <form method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Nume</th>
                            <th>Facultate</th>
                            <th>Medie</th>
                            <th>CNP</th>
                            <th>Email</th>
                            <th>An</th>
                            <th>Caz Special</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="nume" value="<?php echo htmlspecialchars($row['nume']); ?>" required></td>
                            
                            <td>
                                <select name="facultate" required style="width: 100%; height: 35px;">
                                    <?php 
                                    $facultati = ["IESC", "AT", "CT", "DR", "EFSM", "LIT", "MI", "MED", "MUZ", "SC", "SEAA", "SILV"];
                                    foreach($facultati as $fac): ?>
                                        <option value="<?php echo $fac; ?>" <?php if($row['facultate'] == $fac) echo 'selected'; ?>><?php echo $fac; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            
                            <td><input type="text" name="medie" value="<?php echo htmlspecialchars($row['medie']); ?>" required></td>
                            <td><input type="text" name="cnp" value="<?php echo htmlspecialchars($row['cnp']); ?>" required></td>
                            <td><input type="text" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required></td>
                            <td><input type="text" name="anstd" value="<?php echo htmlspecialchars($row['anstd']); ?>" required></td>
                            <td><input type="text" name="caz_special" value="<?php echo htmlspecialchars($row['caz_special']); ?>" required></td>
                        </tr>
                    </tbody>
                </table>

                <div style="text-align: center; margin-top: 20px;">
                    <button type="submit" class="save-row">Salvează Modificările</button>
                </div>
            </form>

            <div style="text-align:center; margin-top:20px;">
                <a href="cazari.php" class="signin-btn" style="color:white; border-color:white; text-decoration: none;">Anulează</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>