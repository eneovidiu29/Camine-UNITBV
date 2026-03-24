<?php session_start(); ?>

<!DOCTYPE html>
<html>

<head>
  <title>Cămine UNITBV | Pagina principală</title>
  <link rel="icon" type="image/x-icon" href="Imagini/icoUni.png" />
  <link rel="stylesheet" href="UNITBV.css" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="scroll.js"></script>
</head>

<body>
  <?php include 'header_menu.php'; ?>

  <div class="video" id="intro">
    <video width="100%" autoplay muted loop>
      <source src="Video/camin.mp4" type="video/mp4" />
      Your browser does not support the video tag.
    </video>

    <div class="offers">
      <a href="#offers">Descoperă căminele</a>
    </div>
  </div>

  <div class="offer-images" id="offers">
    <div class="bundle">
      <a href="decontare.php"><img src="Imagini/busu.jpg" alt="DECONTĂRI" /></a>
      <a href="decontare.php" class="offer-link">DECONTĂRI</a>
    </div>
    <div class="bundle">
      <a href="program.php"><img src="Imagini/mds.png" alt="PROGRAM" /></a>
      <a href="program.php" class="offer-link">PROGRAM</a>
    </div>
    <div class="bundle">
      <a href="cereriCazari.php"><img src="Imagini/camin-colina.jpg" alt="CAZARE" /></a>
      <a href="cereriCazari.php" class="offer-link">CAZARE</a>
    </div>
  </div>

  <?php include 'footer.php'; ?>

 
  <script>
    window.addEventListener("resize", updateVideoSource);
    document.addEventListener("DOMContentLoaded", updateVideoSource); 

    function updateVideoSource() {
      const videoElement = document.querySelector("video");
      const sourceElement = videoElement.querySelector("source");

      if (window.innerWidth < 800) {
        sourceElement.setAttribute("src", "Video/caminTelefon.mp4"); 
      } else {
        sourceElement.setAttribute("src", "Video/camin.mp4"); 
      }

      videoElement.load(); 
    }
  </script>
</body>

</html>