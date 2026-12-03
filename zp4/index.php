<?php
$polaczenie = mysqli_connect("localhost", "root", "", "wyprawy");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Biuro turystyczne</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="wczasy.html">Wczasy</a></li>
            <li><a href="wycieczki.html">Wycieczki</a></li>
            <li><a href="allinclusive.html">All inclusive</a></li>
        </ul>
    </nav>
    <main>
        <aside>
            <h3>Twój cel wyprawy</h3>
            <form action="index.php" method="post">
                <label for="lista">Miejsce wycieczki</label><br>
                <select id="lista" name="lista">
                    <?php
                    
                    $zapytanie = mysqli_query($polaczenie, "SELECT nazwa FROM miejsca ORDER BY nazwa ASC");
                    while($wynik = mysqli_fetch_assoc($zapytanie))
                        {
                            echo "<option>" . $wynik['nazwa'] . "</option>";
                        }
                    ?>
                </select><br>

                <label for="iledo">Ile dorosłych?</label><br>
                <input type="number" id="iledo" name="iledo" min="0" required><br>

                <label for="iled">Ile dzieci?</label><br>
                <input type="number" id="iled" name="iled" min="0" required><br>

                <label for="data">Termin</label><br>
                <input type="date" id="data" name="data" required><br>

                <input type="submit" value="Symulacja ceny"><br>
            </form>

            <h4>Koszt wycieczki</h4>
            <?php
            
            if(isset($_POST['lista'], $_POST['iledo'], $_POST['iled'], $_POST['data']))
                {
                    $lista = mysqli_real_escape_string($polaczenie, $_POST['lista']);
                    $iledo = (int)$_POST['iledo'];
                    $iled = (int)$_POST['iled'];
                    $data = $_POST['data'];

                    $zapytanie2 = mysqli_query($polaczenie, "SELECT cena FROM miejsca WHERE nazwa = '$lista'");

                    while($wynik2 = mysqli_fetch_assoc($zapytanie2))
                        {
                            $cena = $wynik2['cena'];
                            $wartosc = $iledo * $cena + $iled * ($cena / 2);

                            echo "<p>W dniu: " . htmlspecialchars($data) . "</p>";
                            echo "<p>" . $wartosc . " złotych</p>";
                        }
                }
            ?>
        </aside>

        <section>
            <h3>Wycieczki</h3>
            <?php
           
            $zapytanie3 = mysqli_query($polaczenie, "SELECT nazwa, cena, link_obraz FROM miejsca WHERE link_obraz LIKE '0%'");

            while($wynik3 = mysqli_fetch_assoc($zapytanie3))
                {
                    echo "<div class='wycieczka'>";
                    echo "<img src='" . $wynik3['link_obraz'] . "' alt='zdjęcie z wycieczki'>";
                    echo "<h2>" . $wynik3['nazwa'] . "</h2>";
                    echo "<p>" . $wynik3['cena'] . "</p>";
                    echo "</div>";
                }
            ?>
        </section>
    </main>
    <footer><p>Autor: AJ5TD</p></footer>
</body>
</html>
<?php
mysqli_close($polaczenie);
?>