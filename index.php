<?php
session_start();
require "db.php";

// Zjištění celkového počtu položek v košíku pro zobrazení v horním menu
$pocet_v_kosiku = 0;
if (isset($_SESSION['kosik'])) {
    foreach ($_SESSION['kosik'] as $ks) {
        $pocet_v_kosiku += $ks;
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knihkupectví - Katalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">Prodejna <span>Knih</span></div>
            <div class="menu-links">
                <a href="index.php" class="active">Katalog</a>
                <a href="kosik.php" class="kosik-link">Košík (<span style="color:#f1c40f;"><?php echo $pocet_v_kosiku; ?></span>)</a>
                <a href="admin.php">Administrace</a>
            </div>
        </div>
    </nav>

    <div class="container hero-padding">
        <header>
            <h1>Dostupné <span>tituly</span></h1>
            <p class="info-text">Vyberte si knihu a přidejte ji do košíku.</p>
        </header>

        <?php
        // Výpis zpráv (např. úspěšné přidání do košíku)
        if (isset($_SESSION['zprava'])) { 
            echo "<div class='vysledek-zprava'>" . $_SESSION['zprava'] . "</div>";
            unset($_SESSION['zprava']); 
        }
        ?>

        <div class="grid">
            <?php
            // Zobrazení knih, které jsou skladem
            $dostupne = mysqli_query($conn, "SELECT * FROM knihy WHERE skladem > 0");
            
            if ($dostupne && mysqli_num_rows($dostupne) > 0) {
                while ($kniha = mysqli_fetch_assoc($dostupne)) {
                    echo "<div class='karta'>";
                    
                    // Informace o knize
                    echo "<div class='karta-info'>";
                    echo "<h4>" . htmlspecialchars($kniha['nazev']) . "</h4>";
                    echo "<p class='autor'>" . htmlspecialchars($kniha['autor']) . "</p>";
                    echo "<div class='cena-sklad'>";
                    echo "<span class='cena'>" . number_format($kniha['cena'], 0, ',', ' ') . " Kč</span>";
                    echo "<span class='skladem'>Skladem: " . $kniha['skladem'] . " ks</span>";
                    echo "</div></div>";
                    
                    // Tlačítko přidat do košíku
                    echo "<div class='karta-akce'>";
                    echo "<form method='post' action='zpracuj.php' class='akce-form'>";
                    echo "<input type='hidden' name='id_knihy' value='" . $kniha['id'] . "'>";
                    echo "<input type='hidden' name='akce' value='do_kosiku'>";
                    echo "<input type='submit' value='Přidat do košíku' class='btn-buy'>";
                    echo "</form>";
                    echo "</div>";
                    
                    echo "</div>"; // Konec karty
                }
            } else {
                echo "<p style='text-align:center; width:100%;'>Momentálně nemáme žádné knihy skladem. Zkuste to prosím později.</p>";
            }
            ?>
        </div>
    </div>
    
    <footer style="text-align: center; margin-top: 50px; padding: 20px; color: #555; font-size: 0.9rem;">
        &copy; <?php echo date("Y"); ?> Prodejna Knih - E-shop
    </footer>

</body>
</html>