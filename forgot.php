<?php session_start(); ?>



<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Recuperare parolă | Cămine UNITBV</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="UNITBV.css">

  <style>
   .login-error{
  margin-top: 6px;
  background: #ffe5e5;
  border: 1px solid #ffb3b3;
  color: #7a0000;
  padding: 8px 10px;
  border-radius: 8px;
  font-size: 13px;
}


    body{
      background: #f2f0f0;
    }

    html, body{
      height: 100%;
    }

    body{
      display: flex;
      flex-direction: column;
    }

    .login-page{
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 120px;
      padding-bottom: 40px;
      min-height: calc(100vh - 200px);
    }

    .login-card{
      background: rgba(255,255,255,0.95);
      width: 420px;
      max-width: 92%;
      padding: 28px 26px;
      border-radius: 14px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    }

    .login-card h2{
      font-family: "Segoe UI", Arial, sans-serif;
      font-size: 26px;
      font-weight: 700;
      margin-bottom: 10px;
      text-align: center;
      color: #1e1e1e;
    }

    .login-card p{
      text-align: center;
      font-size: 14px;
      color: #555;
      margin-bottom: 20px;
    }

    .login-group{
      margin-bottom: 16px;
    }

    .login-group label{
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #333;
      font-family: "Segoe UI", Arial, sans-serif;
    }

    .login-group input{
      width: 100%;
      height: 42px;
      border-radius: 8px;
      border: 1px solid #cfcfcf;
      padding: 0 12px;
      font-size: 15px;
      outline: none;
      background: #fff;
    }

    .login-group input:focus{
      border-color: #1e1e1e;
      box-shadow: 0 0 0 3px rgba(0,0,0,0.08);
    }

    .login-actions{
      display: flex;
      justify-content: center;
      margin-top: 20px;
    }

    .login-btn{
      all: unset;
      padding: 10px 20px;
      border-radius: 8px;
      background: #1e1e1e;
      color: #fff;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.2s ease;
      text-align: center;
      min-width: 160px;
    }

    .login-btn:hover{
      background: #000;
      transform: translateY(-1px);
    }

    .login-links{
      margin-top: 16px;
      text-align: center;
      font-size: 14px;
    }

    .login-links a{
      color: #1e1e1e;
      text-decoration: underline;
      margin: 0 8px;
    }

    footer.footer{
      position: relative !important;
      margin-top: auto;
    }

    @media (max-width: 600px){
      .login-card{
        padding: 22px;
      }
    }
  </style>
</head>

<body>
  <header class="navbar" id="navbar">
    <a href="index.php"><img src="Imagini/logo_ro-RO.png" id="logo" /></a>

    <div class="space">
      <a href="index.php">Acasă</a>
      <a href="about.php">Despre</a>
      <a href="servicii.php">Servicii</a>
      <a href="contact.html" class="contact">Contact</a>
    </div>
  </header>

  <main class="login-page">
    <div class="login-card">
      <h2>Recuperare parolă</h2>
      <p>Introdu adresa de email asociată contului tău.</p>

      <form action="forgot_process.php" method="POST">
  <div class="login-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required />

    <?php if (!empty($_SESSION["flash"])): ?>
      <div class="login-error">
        <?php echo htmlspecialchars($_SESSION["flash"]); ?>
      </div>
      <?php unset($_SESSION["flash"]); ?>
    <?php endif; ?>
  </div>

  <div class="login-actions">
    <button type="submit" class="login-btn">Recuperează parola</button>
  </div>
</form>


    </div>
  </main>

 <?php include 'footer.php'; ?>

</body>
</html>
