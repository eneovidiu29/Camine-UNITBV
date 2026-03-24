<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Cămine UNITBV | Decontări</title>
  <link rel="icon" type="image/x-icon" href="Imagini/icoUni.png" />
  <link rel="stylesheet" href="UNITBV.css" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="scroll.js"></script>
</head>

<body>
  <?php include 'header_menu.php'; ?>

  <div class="banner-stack">

    <div class="mainimg">
      <img id="mainimg" src="Imagini/Troleibuze-RATBV-linia-2-1536x1021-621350858.jpg" alt="Fundal RATBV" />
    </div>

    <div class="tableContainer" id="pageDecontare">
      <h1>DECONTAREA ABONAMENTELOR</h1>

      <table>
        <thead>
          <tr>
            <th>Seria Abonament</th>
            <th>Ruta Abonament</th>
            <th>Tip Abonament</th>
            <th>Dată</th>
            <th>Valoare (lei)</th>
          </tr>
        </thead>

        <form id="decontareAbonamente" action="saveDecontare.php" method="POST">
          <tbody id="abonamenteTable">
            <tr>
              <td>
                <input
                  name="seriaAbonament"
                  type="text"
                  class="seria-abonament"
                  placeholder="Seria Abonament"
                  required />
              </td>
              <td>
                <input
                  type="text"
                  name="rutaAbonament"
                  class="ruta-abonament"
                  placeholder="Ruta Abonament"
                  required />
              </td>
              <td>
                <select class="tip-abonament" name="tipAbonament">
                  <option value="RATBV">RATBV</option>
                  <option value="Metropolitan">Metropolitan</option>
                  <option value="Extern">Extern</option>
                  <option value="Bilet MaxiTaxi">Bilet MaxiTaxi</option>
                </select>
              </td>
              <td><input type="date" class="data-perioada" name="dataPerioada" required /></td>
              <td>
                <input
                  type="number"
                  class="valoare"
                  name="valoare"
                  placeholder="Valoare (lei)"
                  required />
              </td>
            </tr>
          </tbody>
      </table>
      
      <button id="saveData" class="save-row" type="submit">Salvează</button>
      </form>

      <div style="text-align: center; margin-top: 20px;">
        <button id="ingregDecont">
          <a href="inregistrariDecontare.php" style="text-decoration: none; color: black;">Vizualizează Înregistrările</a>
        </button>
      </div>
    </div> </div> <?php include 'footer.php'; ?>

  <script>
    // Scriptul tău pentru schimbarea imaginii pe mobil este bun, îl păstrăm
    window.addEventListener("resize", updateImageSource);
    document.addEventListener("DOMContentLoaded", updateImageSource);

    function updateImageSource() {
      const imgElement = document.getElementById("mainimg");
      if (imgElement) {
        if (window.innerWidth < 800) {
          imgElement.setAttribute("src", "Imagini/busMobil.png");
        } else {
          imgElement.setAttribute("src", "Imagini/Troleibuze-RATBV-linia-2-1536x1021-621350858.jpg");
        }
      }
    }
  </script>

  <script src="scriptDecontari.js"></script>
</body>

</html>