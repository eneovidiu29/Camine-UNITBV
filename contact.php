<?php
session_start();
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Cămine UNITBV | Contact</title>
    <link rel="icon" type="image/x-icon" href="Imagini/icoUni.png" />
    <link rel="stylesheet" href="UNITBV.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="scroll.js"></script>
    <script src="selectorCamin.js"></script>
    <script src="selectorComplex.js"></script>
  </head>

  <body>
    <?php include 'header_menu.php'; ?>

    <div class="contact-container">
      <form
        action="https://api.web3forms.com/submit"
        method="POST"
        class="contact-left"
      >
        <div class="contact-left-title">
          <h2>Contactează-ne</h2>
          <hr />
        </div>
        <select name="camin" id="camine" class="contact-inputs">
          <option value="camin_1">Căminul 1</option>
          <option value="camin_2">Căminul 2</option>
        </select>
<!-- Replace this placeholder with your real Web3Forms keys locally when testing -->
        <input
          type="hidden"
          name="access_key"
          id="accessKey"
          value="YOUR_WEB3FORMS_KEY_1_HERE" />
        <input
          type="text"
          name="nume"
          placeholder="Nume și prenume"
          class="contact-inputs"
          required
        />
        <input
          type="email"
          name="email"
          placeholder="Email"
          class="contact-inputs"
          required
        />
        <textarea
          name="message"
          placeholder="Mesajul tău"
          class="contact-inputs"
          required
        ></textarea>
        <button type="submit">
          Submit <img src="assets/arrow_icon.png" alt="" />
        </button>
      </form>
      <div class="contact-right">
        <img src="assets/right_img_g.png" alt="" />
      </div>
    </div>

    <div class="harta">
      <select name="complex" id="complex" class="contact-inputs">
        <option value="memo">Memo</option>
        <option value="colina">Colină</option>
      </select>
      <iframe
        id="map"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4690.171275310866!2d25.579602639064838!3d45.6549881048957!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40b35ba0289adb4d%3A0x2500e09f47a625d5!2sMemorandului!5e0!3m2!1sro!2sro!4v1733575725231!5m2!1sro!2sro"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </div>

    <?php include 'footer.php'; ?>

  </body>
</html>
