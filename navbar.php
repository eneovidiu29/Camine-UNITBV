<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<?php if (!empty($_SESSION["username"])): ?>
  <div class="user-menu">
    <span class="user-name"><?= htmlspecialchars($_SESSION["username"]) ?></span>
    <a href="logout.php" class="signout-btn">Log out</a>
  </div>
<?php endif; ?>
