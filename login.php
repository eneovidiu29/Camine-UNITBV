<?php
session_start();
require "db1.php"; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $user = trim($_POST["user"] ?? "");
  $pass = $_POST["pass"] ?? "";

  $stmt = $conn->prepare("SELECT id, username, password_hash, role, nume, prenume, email FROM users WHERE email = ? OR username = ? LIMIT 1");
  $stmt->bind_param("ss", $user, $user);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();

  if ($row && password_verify($pass, $row["password_hash"])) {
  
    $_SESSION["user_id"] = $row["id"];
    $_SESSION["username"] = $row["username"];
    $_SESSION["role"] = $row["role"];
    $_SESSION["nume"] = $row["nume"];
    $_SESSION["prenume"] = $row["prenume"];
    $_SESSION["email"] = $row["email"];
    
    header("Location: index.php"); 
    exit;
  } else {
    $error = "Date de autentificare greșite.";
  }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Autentificare | Cămine UNITBV</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="Imagini/icoUni.png" />
  
  <link rel="stylesheet" href="UNITBV.css">
</head>

<body class="login-page-body">

  <?php include 'header_menu.php'; ?>

  <main class="login-page">
    <div class="login-card">
      <h2>Autentificare</h2>
      
      <?php if (!empty($error)): ?>
        <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form action="login.php" method="POST">
        <div class="login-group">
          <label for="user">Utilizator sau email</label>
          <input type="text" id="user" name="user" required />
        </div>

        <div class="login-group">
          <label for="pass">Parolă</label>
          <input type="password" id="pass" name="pass" required />
        </div>

        <div class="login-actions">
          <button type="submit" class="login-btn">Login</button>
        </div>

        <div class="login-links">
          <a href="register.php">Creare cont</a>
          <a href="forgot.php">Recuperare parolă</a>
        </div>
      </form>
    </div>
  </main>

 <?php include 'footer.php'; ?>

</body>
</html>