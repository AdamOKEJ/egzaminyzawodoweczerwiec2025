<?php
$polaczenie = mysqli_connect("localhost", "root", "", "medica");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Przychodnia medica</title>
    <link rel="shortcut icon" href="obraz2.png" type="image/x-icon">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Abonamenty w przychodni medica</h1>
    </header>
    <article>
        <?php
        $zapytanie = mysqli_query($polaczenie, "SELECT nazwa, cena, opis FROM abonamenty");
        while($wynik = mysqli_fetch_assoc($zapytanie))
            {
            echo "<h3> Pakiet" ." " . $wynik['nazwa'] . " " .  "Cena" . " ". $wynik['cena'] ." " .  "Zł" . "</h3>";
            echo "<p>" . $wynik['opis'] . "</p>";
            }
        ?>
        <a href="opis.html">Dowiedz się więcej.</a>
    </article>
    <main>
        <section>
            <h2>standardowy</h2>
            <ul>
                <?php
                $zapytanie2 = mysqli_query($polaczenie, "SELECT nazwa, cecha FROM abonamenty JOIN szczegolyabonamentu ON abonamenty.id = Abonamenty_id JOIN cechy ON cechy.id = Cechy_id WHERE abonamenty.id = 1");
                echo "<ul>";
                while($wynik2 = mysqli_fetch_assoc($zapytanie2))
                    {
                        echo "<li>" . $wynik2['cecha'] . "</li>";
                    } 
                ?>
            </ul>
        </section>
        <section>
            <h2>premium</h2>
            <ul>
                <?php
                $zapytanie4 = mysqli_query($polaczenie, "SELECT nazwa, cecha FROM abonamenty JOIN szczegolyabonamentu ON abonamenty.id = Abonamenty_id JOIN cechy ON cechy.id = Cechy_id WHERE abonamenty.id = 2");
                echo "<ul>";
                while($wynik4 = mysqli_fetch_assoc($zapytanie4))
                    {
                        echo "<li>" . $wynik4['cecha'] . "</li>";
                    } 
                ?>
            </ul>
        </section>
        <section>
            <h2>dziecko</h2>
            <ul>
                <?php
                $zapytanie3 = mysqli_query($polaczenie, "SELECT nazwa, cecha FROM abonamenty JOIN szczegolyabonamentu ON abonamenty.id = Abonamenty_id JOIN cechy ON cechy.id = Cechy_id WHERE abonamenty.id = 3");
                echo "<ul>";
                while($wynik3 = mysqli_fetch_assoc($zapytanie3))
                    {
                        echo "<li>" . $wynik3['cecha'] . "</li>";
                    } 
                ?>
            </ul>
        </section>
    </main>
    <footer>
        <p><img src="obraz2.png" alt="przychodnia"></p>
        strone wykonal: AJ5TD
    </footer>
</body>
</html>
<?php
mysqli_close($polaczenie);
?>