<?php session_start(); ?>

<!DOCTYPE html>
<html>
  <head>
    <title>Cămine UNITBV | Servicii</title>
    <link rel="icon" type="image/x-icon" href="Imagini/iconUni.png" />
    <link rel="stylesheet" href="UNITBV.css" />
    
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="scroll.js"></script>
  </head>

  <body>
    <?php include 'header_menu.php'; ?>

    <div class="serviciiCamin">
      <div class="servImg">
        <a href="decontare.php"
          ><img src="Imagini/busu.jpg" alt="DECONTĂRI"
        /></a>
        <a href="decontare.php" class="linkServicii">DECONTĂRI</a>
      </div>

      <div class="servImg">
        <a href="program.php"><img src="Imagini/mds.png" alt="PROGRAM" /></a>
        <a href="program.php" class="linkServicii">PROGRAM</a>
      </div>

      <div class="servImg">
        <a href="cereriCazari.php"><img src="Imagini/camin-colina.jpg" alt="CAZARE" /></a>
        <a href="cereriCazari.php" class="linkServicii">CAZARE</a>
      </div>
    </div>

   <?php include 'footer.php'; ?>
    
  </body>
</html>
