<?php
session_start();
require "db1.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: programari.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume = $_POST['nume'];
    $complex = $_POST['complex'];
    $camin = $_POST['camin'];
    $etaj = $_POST['etaj'];
    $nr_masina = $_POST['nr_masina'];
    $data = $_POST['data_programare'];
    $ora = $_POST['ora_programare'];

    $sql = "UPDATE programari SET nume=?, complex=?, camin=?, etaj=?, nr_masina=?, data_programare=?, ora_programare=? WHERE id=?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sssssssi", $nume, $complex, $camin, $etaj, $nr_masina, $data, $ora, $id);

    if ($stmt->execute()) {
        header("Location: programari.php?msg=editat");
        exit();
    } else {
        $error = "Eroare update: " . $conn->error;
    }
}

$stmt = $conn->prepare("SELECT * FROM programari WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) die("Programarea nu există.");
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <title>Editare Programare</title>
    <link rel="stylesheet" href="UNITBV.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    </head>
<body>
    <?php include 'header_menu.php'; ?>

    <div class="banner-stack">
        <div class="mainimg">
            <img src="Imagini/masini.jpg" style="filter: brightness(40%);">
        </div>

        <div class="tableContainer">
            <h1>Editare Programare #<?php echo $id; ?></h1>

            <form method="POST">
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
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="nume" value="<?php echo htmlspecialchars($row['nume']); ?>" required></td>
                            
                            <td>
                                <select name="complex" required style="width:90%; margin:0 auto; display:block; height:35px;">
                                    <option value="Memo" <?php if($row['complex']=='Memo') echo 'selected'; ?>>Memo</option>
                                    <option value="Colina" <?php if($row['complex']=='Colina') echo 'selected'; ?>>Colina</option>
                                </select>
                            </td>
                            
                            <td>
                                <input type="text" name="camin" value="<?php echo htmlspecialchars($row['camin']); ?>" required placeholder="ex: C1">
                            </td>
                            
                            <td>
                                <select name="etaj" required style="width:90%; margin:0 auto; display:block; height:35px;">
                                    <?php for($i=0; $i<=4; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php if($row['etaj']==$i) echo 'selected'; ?>>Etaj <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </td>
                            
                            <td>
                                <select name="nr_masina" required style="width:90%; margin:0 auto; display:block; height:35px;">
                                    <?php for($i=1; $i<=4; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php if($row['nr_masina']==$i) echo 'selected'; ?>><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </td>
                            
                            <td><input type="date" name="data_programare" value="<?php echo htmlspecialchars($row['data_programare']); ?>" required></td>
                            
                            <td>
                                <select name="ora_programare" required style="width:90%; margin:0 auto; display:block; height:35px;">
                                    <?php 
                                    $ore = ["7:00","8:00","9:00","10:00","11:00","12:00","13:00","14:00","15:00","16:00","17:00","18:00","19:00","20:00","21:00","22:00"];
                                    foreach($ore as $ora): ?>
                                        <option value="<?php echo $ora; ?>" <?php if($row['ora_programare']==$ora) echo 'selected'; ?>><?php echo $ora; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <div style="text-align: center; margin-top: 20px;">
                    <button type="submit" class="save-row">Salvează</button>
                </div>
            </form>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="programari.php" class="signin-btn" style="color:white; border-color:white; text-decoration: none;">Anulează</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>