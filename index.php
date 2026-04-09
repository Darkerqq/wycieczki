<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biuro turystyczne</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <ul>
            <li><a href="wczasy.html">Wczasy</a></li>
            <li><a href="wycieczki.html">Wycieczki</a></li>
            <li><a href="allinclusive.html">All inclusive</a></li>
        </ul>
    </header>

    <main>
        <aside>
            <h3>Twój cel wyprawy</h3>
            <form action="index.php" method="post">
                <label for="miejsceWycieczki">Miejsce wycieczki</label><br>
                <select name="miasto" id="miejsceWycieczki">
                    <?php
                        $conn = new mysqli("127.0.0.1", "root","" , "wyprawy");
                        $zapytanie1 = "SELECT nazwa FROM miejsca ORDER BY nazwa ASC"; 
                        $odpowiedz1 = $conn->query($zapytanie1);

                        while($wartosc = $odpowiedz1->fetch_assoc()){
                            echo "<option>".$wartosc['nazwa']."</option>";
                        }
                    ?>
                    
                </select>
                <label for="ileDoroslych">Ile dorosłych?</label><br>
                <input type="number" id="ileDoroslych" name="dorosli"><br>
                <label for="ileDzieci">Ile dzieci?</label><br>
                <input type="number" id="ileDzieci" name="dzieci"><br>
                <label for="termin">Termin</label><br>
                <input type="date" id="termin"><br>
                <input type="submit" value="Symulacja ceny"><br>
                <h4>Koszt wycieczki</h4>

                <?php
                if (isset($_POST['miasto']) &&  isset($_POST['dorosli']) &&  isset($_POST['dzieci'])){
                    $miasto = $_POST['miasto'];
                    $iloscDoroslych = $_POST['dorosli'];
                    $iloscDzieci = $_POST['dzieci'];
                    $zapytanie2 = "SELECT cena FROM miejsca WHERE nazwa = '$miasto'";
                    $odpowiedz2 = $conn->query($zapytanie2);
                    $pobranaOdpowiedz2 = $odpowiedz2->fetch_assoc();
                    $cena = (int)$pobranaOdpowiedz2['cena'];
                    $finalnaKwota = ($cena * $iloscDoroslych) + (($cena / 2) * $iloscDzieci);
                    
                    
                    
                    echo "<p>".$finalnaKwota."złotych</p>";
                    
                    
                };

                ?>
            </form>
        </aside>
            
        <section>
            <h3>Wycieczki</h3>
            <?php
                $zapytanie3 = "SELECT nazwa, cena, link_obraz FROM miejsca WHERE link_obraz LIKE '0%'";
                $odpowiedz3 = $conn->query($zapytanie3);
                
                
                while ($wiersz = $odpowiedz3->fetch_assoc()){
                    
                    $nazwaZdjecia = $wiersz['link_obraz'];
                    $nazwaMiejscowosci = $wiersz['nazwa'];
                    $cenaMiejsca = $wiersz['cena'];
                    echo '<div class="wycieczka"><img src="'.$nazwaZdjecia.'" alt="zdjęcie z wycieczki">';
                    echo "<h2>".$nazwaMiejscowosci."</h2>";
                    echo  "<p>".$cenaMiejsca."</p>";
                    echo '</div>';
                }
                
            ?>
            
        </section>
    </main>

    <footer>
        <p>Autor: Tomek</p>
    </footer>
</body>
</html>