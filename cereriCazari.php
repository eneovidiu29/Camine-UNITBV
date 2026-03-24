<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <title>Cămine UNITBV | Cerere precazare</title>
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
            <img id="mainimg" src="Imagini/cam.png" alt="Camine Unitbv" />
        </div>

        <div class="tableContainer" id="preCazare">

            <h1>Cerere Pre-Cazare</h1>

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="success-message">
                    ✅ Cererea a fost înregistrată cu succes!
                </div>
            <?php endif; ?>

            <form action="procesareCerere.php" method="POST">
                
                <table>
                    <thead>
                        <tr>
                            <th>Nume</th>
                            <th>Facultate</th>
                            <th>Medie</th>
                            <th>CNP</th>
                            <th>E-mail</th>
                            <th>Anul de studiu</th>
                            <th>Caz special</th>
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

                                <input type="text" id="nume" name="nume" required placeholder="Nume"
                                    value="<?php echo $is_student ? htmlspecialchars($nume_complet) : ''; ?>"
                                    <?php echo $is_student ? 'readonly' : ''; ?>>
                            </td>
                            <td>
                                <select class="facultate" name="facultate" required>
                                    <option value="" disabled selected>Alege</option>
                                    <option value="IESC">IESC</option>
                                    <option value="AT">AT</option>
                                    <option value="CT">CT</option>
                                    <option value="DR">DR</option>
                                    <option value="EFSM">EFSM</option>
                                    <option value="LIT">LIT</option>
                                    <option value="MI">MI</option>
                                    <option value="MED">MED</option>
                                    <option value="MUZ">MUZ</option>
                                    <option value="SC">SC</option>
                                    <option value="SEAA">SEAA</option>
                                    <option value="SILV">SILV</option>
                                </select>
                            </td>
                            <td><input type="text" id="medie" name="medie" required placeholder="Medie"></td>
                            <td><input type="text" id="cnp" name="cnp" required placeholder="CNP"></td>
                            <td>
                                <?php
                                $email_user = '';
                                if (isset($_SESSION['email'])) {
                                    $email_user = $_SESSION['email'];
                                }
                                ?>

                                <input type="text" id="email" name="email" required placeholder="Email"
                                    value="<?php echo $is_student ? htmlspecialchars($email_user) : ''; ?>"
                                    <?php echo $is_student ? 'readonly' : ''; ?>>
                            </td>
                            <td><input type="number" id="anstd" name="anstd" required placeholder="An"></td>
                            <td><input type="text" id="caz_special" name="num" required placeholder="Caz Special"></td>
                        </tr>
                    </tbody>
                </table>

                <div style="text-align:center; margin-top:20px;">
                    <button class="buton-fr" type="submit">Trimite</button>
                </div>

            </form> </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        window.addEventListener("resize", updateImageSource);
        document.addEventListener("DOMContentLoaded", updateImageSource);

        function updateImageSource() {
            const imgElement = document.getElementById("mainimg");

            if (imgElement) {
                if (window.innerWidth < 800) {
                    imgElement.setAttribute("src", "Imagini/camMobil.png");
                } else {
                    imgElement.setAttribute("src", "Imagini/cam.png");
                }
            }
        }
    </script>

</body>
</html>