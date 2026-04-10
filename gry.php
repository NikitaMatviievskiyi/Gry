<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <header>
        <h1>Ranking gier komputerowych</h1>
    </header>
    <section id="lewy">
        <h3>Top 5 gier w tym miesiącu</h3>
        <ul>
            <?php
            $polaczenie = mysqli_connect("localhost", "root", "", "gry");

            $zapytanie1 = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
            $wynik1 = mysqli_query($polaczenie, $zapytanie1);
            while($wiersz = mysqli_fetch_array($wynik1)){
                echo "<li>" . $wiersz['nazwa'] . " <span class='punkty'>" . $wiersz['punkty'] . "</span></li>";
            }
            ?>

        </ul>
        <h3>Nasz sklep</h3>
        <a href="http://sklep.gry.pl">Tu kupisz gry</a>

    </section>
    <section id="srodkowy">

        <?php
        $zapytanie2 = "SELECT id, nazwa, zdjecie FROM gry";
        $wynik2 = mysqli_query($polaczenie, $zapytanie2);
        while ($wiersz = mysqli_fetch_array($wynik2)) {
            echo "<div>";
            echo "<img src='" . $wiersz['zdjecie'] . "' alt='" . $wiersz['nazwa'] . "' title ='" . $wiersz['id'] . "'>";
            echo "<p>" . $wiersz['nazwa'] . "</p>";
            echo "</div>";
        }
        ?>

    </section>
    <section id="prawy">
        <h3>Dodaj nową grę</h3>
        <from method="POST">
            Nazwa :<br>
            <input type="text" name="nazwa"><br>
            Opis :<br>
            <textarea name="opis"></textarea><br>
            Cena :<br>
            <input type="number" name="cena"><br>
            Zdjęcie :<br>
            <input type="text" name="zdjecie"><br><br>
            <button type="submit">DODAJ</button>
        </from>
        <?php
        if (isset($_POST['nazwa'])){
            $nazwa = $_POST['nazwa'];
            $opis = $_POST['opis'];
            $cena = $_POST['cena'];
            $zdjecie = $_POST['zdjecie'];

            $zapytanie4 = "INSERT INTO gry (nazwa, opis, cena, zdjecie, punkty) 
            VALUES ('$nazwa', '$opis', '$cena', '$zdjecie', 0)";
            mysqli_query($polaczenie, $zapytanie4);
        }
        ?>
    </section>

    <footer>
        <h3>Stronę wykonał</h3>
        <p>nikita</p>
        <form method="POST">
            <input type="text" name="id_gry">
            <button type="submit">Pokaż opis</button>
            </from>
    </footer>
</body>

</html>