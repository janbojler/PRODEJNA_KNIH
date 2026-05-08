<?php
session_start();
require "db.php";
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Nákupní košík</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">Prodejna <span>Knih</span></div>
            <div class="menu-links">
                <a href="index.php">Katalog</a>
                <a href="kosik.php" class="active">Košík</a>
            </div>
        </div>
    </nav>

    <div class="container hero-padding">
        <h2 class="section-title">Váš nákupní košík</h2>

        <?php
        if (empty($_SESSION['kosik'])) {
            echo "<p style='text-align:center; font-size: 1.2rem; margin-top: 50px;'>Váš košík je zatím prázdný.</p>";
            echo "<div style='text-align:center; margin-top:20px;'><a href='index.php' class='btn-buy' style='display:inline-block; width:auto; text-decoration:none;'>Zpět do obchodu</a></div>";
        } else {
            echo "<div class='kosik-wrapper'>";
            echo "<div class='kosik-polozky'>";
            
            $celkova_cena = 0;
            
            foreach ($_SESSION['kosik'] as $id_knihy => $mnozstvi) {
                $dotaz = mysqli_query($conn, "SELECT nazev, cena FROM knihy WHERE id = $id_knihy");
                if ($kniha = mysqli_fetch_assoc($dotaz)) {
                    $cena_za_polozky = $kniha['cena'] * $mnozstvi;
                    $celkova_cena += $cena_za_polozky;
                    
                    echo "<div class='kosik-item'>";
                    echo "<div><strong>" . htmlspecialchars($kniha['nazev']) . "</strong></div>";
                    echo "<div>$mnozstvi ks</div>";
                    echo "<div style='color:#3498db; font-weight:bold;'>" . number_format($cena_za_polozky, 0, '', ' ') . " Kč</div>";
                    echo "</div>";
                }
            }
            
            echo "<div class='kosik-celkem'>Celkem k úhradě: <span>" . number_format($celkova_cena, 0, '', ' ') . " Kč</span></div>";
            echo "</div>"; // konec polozek

            // Fakturační formulář
            echo "<div class='fakturace-box'>";
            echo "<h3>Fakturační údaje</h3>";
            echo "<form method='post' action='zpracuj.php'>";
            echo "<input type='hidden' name='akce' value='dokoncit_objednavku'>";
            echo "<p><label><strong>Jméno a příjmení:</strong></label><input type='text' name='jmeno' required></p>";
            echo "<p><label><strong>E-mail:</strong></label><input type='email' name='email' required></p>";
            echo "<p><label><strong>Doručovací adresa:</strong></label><input type='text' name='adresa' placeholder='Ulice, Město, PSČ' required></p>";
            echo "<input type='submit' value='Závazně objednat' class='btn-buy' style='background:#2ecc71;'>";
            echo "</form>";
            echo "</div>";
            
            echo "</div>"; // konec wrapperu
        }
        ?>
    </div>
</body>
</html>