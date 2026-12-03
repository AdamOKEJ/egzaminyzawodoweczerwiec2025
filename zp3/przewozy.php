<?php
$polaczenie = mysqli_connect("localhost", "root", "", "przewozy");
if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        mysqli_query($polaczenie, "DELETE FROM zadania WHERE `zadania`.`id_zadania` = $id");
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Firma przewozowa</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Firma przewozowa półdarmo</h1>
    </header>
    <nav>
        <a href="kw1.png">kwerenda 1</a>
        <a href="kw2.png">kwerenda 2</a>
        <a href="kw3.png">kwerenda 3</a>
        <a href="kw4.png">kwerenda 4</a>
        </nav>
    <main>
        <section id="lewa">
            <h2>Zadania do wykonania</h2>
            <table>
                <tbody>
                    <tr><th>Zadanie do wykonania</th><th>Data realizacji</th><th>akcja</th></tr>
                    <?php
                    $zapytanie = mysqli_query($polaczenie, "SELECT id_zadania, zadanie, data FROM zadania");
                    while($wynik = mysqli_fetch_assoc($zapytanie))
                        {
                            echo "<tr><td>" . $wynik['zadanie'] . "</td> <td>" . $wynik['data'] . "</td> <td> <a href='przewozy.php?id=" . $wynik['id_zadania'] . "'>usun</a>";
                            
                            
                        }
                    ?>

                   
                </tbody>
            </table>
            <form action="przewozy.php" method="post" id="formularz">
            <label for="zadanie">Zadanie do wykonania</label>
            <input type="text" name="zadanie" id="zadanie"><br>
            <label for="data">Data realizacji:</label>
            <input type="date" name="data" id="data">
            <input type="submit" value="dodaj" name="wyslij">
            </form>
            <?php
            if(isset($_POST['zadanie'], $_POST['data']))
                {
                   $zadanie = $_POST['zadanie'];
                    $data = $_POST['data'] ;
                    mysqli_query($polaczenie, "INSERT INTO `zadania` (`id_zadania`, `zadanie`, `data`, `osoba_id`) VALUES (NULL, '$zadanie', '$data', '1')");
                }
            ?>
        </section>
        <section id="prawa">
        <img src="auto.png" alt="auto firmowe">
        <h3>Nasza specjalność</h3>
        <ul>
            <li>Przeprowadzki</li>
            <li>Przewóz mebli</li>
            <li>Przesyłki gabarytowe</li>
            <li>Wynajem pojazdów</li>
            <li>Zakupy towarów</li>
        </ul>
        </section>
    </main>
    <footer>
    <p>Strone wykonal: AJ5TD</p>
    </footer>
</body>
</html>
<?php
mysqli_close($polaczenie);
?>