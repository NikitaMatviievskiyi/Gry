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
            $conn = new mysqli("localhost", "root", "", "gry");

            $sql1 = "SELECT";
            ?>
            <li>Gra 1</li>
            <li>Gra 2</li>
            <li>Gra 3</li>
            <li>Gra 4</li>
            <li>Gra 5</li>
        </ul>
        <h3>Nasz sklep</h3>
        <a href="http://sklep.gry.pl">Tu kupisz gry</a>
    
    </section>
    <section id="srodkowy">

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
</section>

    <footer>
  <h3>Stronę wykonał</h3>
        <p>nikita</p>
        <form method="POST">
            <input type = "text" name = "id_gry">
            <button type = "submit">Pokaż opis</button>
        </from>
    </footer>
</body>

</html>