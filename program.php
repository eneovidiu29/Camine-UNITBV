<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Cămine UNITBV | Program mașini de spălat</title>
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
            <img id="mainimg" src="Imagini/masini.jpg" alt="Masini de spalat" />
        </div>

        <div class="tableContainer" id="pageProgramare">
            <h1>Programare Spălat Haine</h1>

            <form id="programareForm" action="save_programare.php" method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Nume</th>
                            <th>Complex</th>
                            <th>Camin</th>
                            <th>Etaj</th>
                            <th>Numar masina de spalat</th>
                            <th>Data programarii</th>
                            <th>Ora programarii</th>
                        </tr>
                    </thead>
                    <tbody id="abonamenteTable">
                        <tr>
                            <td>
                                <?php
                      
                                $is_student = (isset($_SESSION['role']) && $_SESSION['role'] === 'student');

                                $nume_complet = '';
                                if (isset($_SESSION['nume']) && isset($_SESSION['prenume'])) {
                                    $nume_complet = $_SESSION['nume'] . ' ' . $_SESSION['prenume'];
                                }
                                ?>

                                <input type="text" id="nume" name="nume" placeholder="Nume" required
                                    value="<?php echo $is_student ? htmlspecialchars($nume_complet) : ''; ?>"
                                    <?php echo $is_student ? 'readonly' : ''; ?>>
                            </td>
                            <td>
                                <select name="complex" class="complexProgram" required>
                                    <option value="" disabled selected>Alege Complexul</option>
                                    <option value="Memo">Memo</option>
                                    <option value="Colina">Colina</option>
                                </select>
                            </td>
                            <td>
                                <select name="camin" class="caminProgram" required>
                                    <option value="" disabled selected>Alege Căminul</option>
                                </select>
                            </td>
                            <td>
                                <select name="etaj" required>
                                    <option value="" disabled selected>Alege Etajul</option>
                                    <option value="0">Parter</option>
                                    <option value="1">Etaj 1</option>
                                    <option value="2">Etaj 2</option>
                                    <option value="3">Etaj 3</option>
                                    <option value="4">Etaj 4</option>
                                </select>
                            </td>
                            <td>
                                <select name="nr-masina" id="nr-masina" required>
                                    <option value="" disabled selected>Alege Mașina</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                            </td>
                            <td>
                                <input type="date" name="data-programare" required>
                            </td>
                            <td>
                                <select id="ora-programare" name="ora-programare" required>
                                    <option value="" disabled selected>Alege Ora</option>
                                    <option value="7:00">7:00</option>
                                    <option value="8:00">8:00</option>
                                    <option value="9:00">9:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="12:00">12:00</option>
                                    <option value="13:00">13:00</option>
                                    <option value="14:00">14:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="16:00">16:00</option>
                                    <option value="17:00">17:00</option>
                                    <option value="18:00">18:00</option>
                                    <option value="19:00">19:00</option>
                                    <option value="20:00">20:00</option>
                                    <option value="21:00">21:00</option>
                                    <option value="22:00">22:00</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <button type="submit" class="save-row">Trimite</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <button class="butonInregistrari">
                    <a href="programari.php" style="text-decoration: none; color: black;">Accesează Înregistrările</a>
                </button>
            </div>

        </div>
    </div> <?php include 'footer.php'; ?>

    <script>
        window.addEventListener("resize", updateImageSource);
        document.addEventListener("DOMContentLoaded", updateImageSource);

        function updateImageSource() {
            const imgElement = document.getElementById("mainimg");

            if (imgElement) {
                if (window.innerWidth < 800) {
                    imgElement.setAttribute("src", "Imagini/masiniMobil.png");
                } else {
                    imgElement.setAttribute("src", "Imagini/masini.jpg");
                }
            }
        }
    </script>

    <script src="script_select.js"></script>

</body>

</html>