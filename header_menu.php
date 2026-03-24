<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar" id="navbar">
  <a href="index.php"><img src="Imagini/logo_ro-RO.png" id="logo" alt="Logo" /></a>

  <div class="hamburger">
    <div></div>
    <div></div>
    <div></div>
  </div>

  <div class="space">
    <?php 
      $current_page = basename($_SERVER['PHP_SELF']);
    ?>

    <a href="index.php" <?php if($current_page == 'index.php') echo 'id="active"'; ?>>Acasă</a>
    <a href="about.php" <?php if($current_page == 'about.php') echo 'id="active"'; ?>>Despre</a>
    <a href="servicii.php" <?php if($current_page == 'servicii.php' || $current_page == 'decontare.php' || $current_page == 'program.php' || $current_page == 'cereriCazari.php') echo 'id="active"'; ?>>Servicii</a>
    
    <a href="contact.php" <?php if($current_page == 'contact.php') echo 'id="active"'; ?>>Contact</a>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="admin.php" <?php if($current_page == 'admin.php') echo 'id="active"'; ?> style="color: #d93025;">Admin Panel</a>
    <?php endif; ?>

    <?php if (empty($_SESSION["username"])): ?>
        <a href="login.php" <?php if($current_page == 'login.php') echo 'id="active"'; ?>>Login</a>
    <?php endif; ?>

    <?php include "navbar.php"; ?>
  </div>
</header>