<?php
session_start();
require "db1.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $nume     = trim($_POST["nume"] ?? "");
  $prenume  = trim($_POST["prenume"] ?? "");
  $email    = trim($_POST["email"] ?? "");
  $username = trim($_POST["username"] ?? "");
  $pass     = $_POST["pass"] ?? "";
  $pass2    = $_POST["pass2"] ?? "";

  if ($pass !== $pass2) {
    $error = "Parolele nu coincid.";
  } else {
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
    $check->bind_param("ss", $email, $username);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
      $error = "Email sau username deja folosit.";
    } else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);

      $stmt = $conn->prepare("INSERT INTO users (nume, prenume, email, username, password_hash) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("sssss", $nume, $prenume, $email, $username, $hash);

      if ($stmt->execute()) {
        $_SESSION["flash"] = "Cont creat cu succes! Te poți autentifica.";
        $_SESSION["flash_type"] = "ok";
        header("Location: login.php");
        exit;
      } else {
        $error = "Eroare la creare cont.";
      }
    }
  }
}
?>


<!DOCTYPE html>
<html lang="ro">

<head>
  <meta charset="UTF-8">
  <title>Creare cont | Cămine UNITBV</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="UNITBV.css">

  <style>
    .login-error {
      background: #ffe5e5;
      border: 1px solid #ffb3b3;
      color: #7a0000;
      padding: 10px 12px;
      border-radius: 10px;
      margin: 10px 0 16px;
      font-size: 14px;
    }

    .login-ok {
      background: #e7ffe7;
      border: 1px solid #b9ffb9;
      color: #0a5a0a;
      padding: 10px 12px;
      border-radius: 10px;
      margin: 10px 0 16px;
      font-size: 14px;
    }

    body {
      background: #f2f0f0;
    }

    html,
    body {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    .login-page {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 120px;
      padding-bottom: 40px;
      min-height: calc(100vh - 200px);
    }


    .login-card {
      background: rgba(255, 255, 255, 0.95);
      width: 520px;
      max-width: 92%;
      padding: 28px 26px;
      border-radius: 14px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(2px);
    }

    .login-card h2 {
      font-family: "Segoe UI", "Inter", Arial, sans-serif;
      font-size: 26px;
      font-weight: 700;
      margin-bottom: 20px;
      text-align: center;
      color: #1e1e1e;
    }

    .login-group {
      margin-bottom: 14px;
    }

    .login-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #333;
      font-family: "Segoe UI", "Inter", Arial, sans-serif;
    }

    .login-group input {
      width: 100%;
      height: 42px;
      border-radius: 8px;
      border: 1px solid #cfcfcf;
      padding: 0 12px;
      font-size: 15px;
      outline: none;
      font-family: "Segoe UI", "Inter", Arial, sans-serif;
      background: #fff;
    }

    .login-group input:focus {
      border-color: #1e1e1e;
      box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.08);
    }

    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .login-actions {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 20px;
    }

    .login-btn {
      all: unset;
      padding: 10px 18px;
      border-radius: 8px;
      background: #1e1e1e;
      color: #fff;
      font-family: "Segoe UI", "Inter", Arial, sans-serif;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.2s ease;
      text-align: center;
      min-width: 140px;
    }

    .login-btn:hover {
      background: #000;
      transform: translateY(-1px);
    }

    .login-links {
      margin-top: 16px;
      text-align: center;
      font-size: 14px;
      font-family: "Segoe UI", "Inter", Arial, sans-serif;
    }

    .login-links a {
      color: #1e1e1e;
      text-decoration: underline;
      margin: 0 8px;
    }


    footer.footer {
      position: relative !important;
      margin-top: auto;
    }

    @media (max-width: 700px) {
      .grid-2 {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 600px) {
      .login-card {
        padding: 22px;
      }
    }
  </style>
</head>

<body>

  <header class="navbar" id="navbar">
    <a href="index.html"><img src="Imagini/logo_ro-RO.png" id="logo" /></a>

    <div class="space">
      <a href="index.php">Acasă</a>
      <a href="about.php">Despre</a>
      <a href="servicii.php">Servicii</a>
      <a href="contact.html" class="contact" id="contact">Contact</a>
    </div>
  </header>

  <main class="login-page">
    <div class="login-card">
      <h2>Creare cont</h2>
      <?php if (!empty($error)): ?>
        <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <?php if (!empty($_SESSION["flash"])): ?>
        <div class="login-ok"><?php echo htmlspecialchars($_SESSION["flash"]); ?></div>
        <?php unset($_SESSION["flash"], $_SESSION["flash_type"]); ?>
      <?php endif; ?>

      <form action="register.php" method="POST">

        <div class="grid-2">
          <div class="login-group">
            <label for="nume">Nume</label>
            <input type="text" id="nume" name="nume" required />
          </div>

          <div class="login-group">
            <label for="prenume">Prenume</label>
            <input type="text" id="prenume" name="prenume" required />
          </div>
        </div>

        <div class="login-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required />
        </div>

        <div class="login-group">
          <label for="username">Utilizator</label>
          <input type="text" id="username" name="username" required />
        </div>

        <div class="grid-2">
          <div class="login-group">
            <label for="pass">Parolă</label>
            <input type="password" id="pass" name="pass" required />
          </div>

          <div class="login-group">
            <label for="pass2">Confirmă parola</label>
            <input type="password" id="pass2" name="pass2" required />
          </div>
        </div>

        <div class="login-actions">
          <button type="submit" class="login-btn">Creare cont</button>
        </div>

        <div class="login-links">
          <a href="login.php">Ai deja cont? Autentificare</a>
        </div>
      </form>
    </div>
  </main>

  <?php include 'footer.php'; ?>

</body>

</html>