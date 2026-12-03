<?php
$polaczenie = mysqli_connect("localhost","root","","opony");
header('refresh: 10');
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPONY</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <main>
        <aside>
            <?php
            $zapytanie = mysqli_query($polaczenie, "SELECT * FROM opony ORDER BY `cena` ASC LIMIT 10;");
            
            while($wynik = mysqli_fetch_assoc($zapytanie))
                {
                    echo "<div class='opona'>";
                    if($wynik['sezon'] == "letnia")
                        {
                            echo "<img src='lato.png'>";
                        }
                        elseif($wynik['sezon'] == "zimowa")
                            {
                                echo "<img src='zima.png'>";
                            }
                            elseif($wynik['sezon'] == "uniwersalna"){
                                echo "<img src='uniwer.png'>";
                            }
                    echo "<h4> Opona:" . $wynik['producent']  . $wynik['model'] . "</h4>";
                    echo "<h3> Cena:" . $wynik['cena'] . "</h3>";
                    echo "</div>";
                }
            ?>
            
            <p><a href="http://opona.pl/">Więcej ofert</a></p>
        </aside>
        <section id="gorna"><img src="opona.png" alt="Opona">
            <h2>Opona dnia:</h2>
            <?php
            $zapytanie2 = mysqli_query($polaczenie, "SELECT `producent`,`model`,`sezon`,`cena` FROM opony WHERE `nr_kat` = 9;");
            while($wynik2 = mysqli_fetch_assoc($zapytanie2))
                {
                    echo "<h2>" . $wynik2['producent'] . "model" . $wynik2['model'] . "</h2>";
                    echo "<h2> Sezon:" . $wynik2['sezon'] . "</h2>";
                    echo "<h2> Tylko:" . $wynik2['cena'] . " zł! </h2>";
                }
            ?>
        </section>
        <section id="dol">
            <h2>Najnowsze zamówienie</h2>
            <?php
            $zapytanie3 = mysqli_query($polaczenie, "SELECT `id_zam`,`ilosc`, opony.model, opony.cena FROM `zamowienie` JOIN opony ON opony.nr_kat = zamowienie.nr_kat ORDER BY RAND() LIMIT 1;");
            while($wynik3 = mysqli_fetch_assoc($zapytanie3)){
                echo "<h2>" . $wynik3['id_zam'] . $wynik3['ilosc'] . "sztuki modelu" . $wynik3['model'] . "</h2>";
                $wartosc = $wynik3['cena'] * $wynik3['ilosc'];
                echo "<h2> Wartość zamówienia" . $wartosc . "zł</h2>";
            }
            ?>
        </section>
    </main>
    <footer><p>Strone wykonał: AJ5TD</p></footer>

</body>
</html>
<?php
mysqli_close($polaczenie);
?>
