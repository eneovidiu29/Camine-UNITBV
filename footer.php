<footer class="footer">
  <ul class="menu">
    <li class="menu__item"><a class="menu__link" href="index.php">Acasă</a></li>
    <li class="menu__item"><a class="menu__link" href="about.php">Despre</a></li>
    <li class="menu__item"><a class="menu__link" href="servicii.php">Servicii</a></li>
    <li class="menu__item"><a class="menu__link" href="contact.php">Contact</a></li>
  </ul>
  <p>&copy; <?php echo date("Y"); ?> Universitatea Transilvania din Brașov | Toate drepturile rezervate</p>
</footer>

 <script>
    document.addEventListener("DOMContentLoaded", function() {
      document.querySelector(".hamburger").addEventListener("click", function() {
        this.classList.toggle("active");
        document.querySelector(".space").classList.toggle("active");
      });
    });
  </script>