<?php 
    $id = mysqli_connect("localhost","root","","bazar");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zdrowy bazarek</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zdrowy bazarek</h1>
    </header>
    <nav>
        <?php 
            $zap1 = "SELECT t.nazwa, t.plik  FROM towar t LIMIT 10;";
            $que1 = mysqli_query($id, $zap1);
            while($wynik1 = mysqli_fetch_array($que1)){
                echo "<img src='$wynik1[1]' alt = '$wynik1[0]'>";
            }
        ?>
    </nav>
    <main>
        <aside>
            <img src="market.png" alt="bazarek">
        </aside>
        <section>
            <p>Wybierz owoc lub warzywo i podaj jego wagę:</p>
            <form method="post" action="">
                <select name="co">
                    <?php
                        $zap2 = "SELECT t.id, t.nazwa FROM towar t;";
                        $que2 = mysqli_query($id, $zap2);
                        while($wynik2 = mysqli_fetch_array($que2)){
                            echo "<option value = '$wynik2[0]'>$wynik2[1]</option>'";
                        }
                    ?>
                </select>
                <input type="number" name="li">
                <input type="submit" value="Zamów">
            </form>
            <?php
                $il = $_POST["li"];
                $co = $_POST["co"];
                $zap3 = "SELECT t.rodzaj, t.nazwa, t.cena FROM towar t WHERE t.id = $co;";
                $que3 = mysqli_query($id, $zap3);
                $wynik3 = mysqli_fetch_array($que3);
                $kg = $wynik3[2] * $il;
                echo "$wynik3[0] $wynik3[1] wartość: $kg zł";
                $zap4 = "INSERT INTO `zamowienie` (`id_towar`, `liczba_kg`, `id_sklep`) VALUES ($co, $il, 1);";
                mysqli_query($id, $zap4);
            ?>
        </section>
    </main>
    <footer>
        <p>Strone opracował: Konrad Kuna</p>
    </footer>
</body>
</html>
<?php 
    mysqli_close($id);
?>