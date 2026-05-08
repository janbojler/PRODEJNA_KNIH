<?php
session_start();
require "db.php";

// Bezpečnostní brána: Kdo není přihlášen, je přesměrován na login!
if (!isset($_SESSION['admin_prihlasen'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Administrace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar" style="border-bottom-color: #f39c12;">
        <div class="nav-container">
            <div class="logo">Admin <span>Panel</span></div>
            <div class="menu-links">
                <a href="index.php">Zpět na E-shop</a>
                <a href="logout.php" style="color:#e74c3c; font-weight:bold;">Odhlásit se</a>
            </div>
        </div>
    </nav>

    <div class="container hero-padding">
        <h2 class="section-title admin-title">Sklad a Objednávky</h2>
        
        <?php
        if (isset($_SESSION['zprava'])) { 
            echo "<div class='vysledek-zprava' style='border-color:#f39c12; color:#f39c12; background:rgba(243,156,18,0.1);'>" . $_SESSION['zprava'] . "</div>";
            unset($_SESSION['zprava']); 
        }
        ?>

        <div class="admin-grid">
            <div class="vyprodane-box">
                <h3>Knihy k naskladnění</h3>
                <ul>
                    <?php
                    $vyprodane = mysqli_query($conn, "SELECT * FROM knihy WHERE skladem = 0");
                    if (mysqli_num_rows($vyprodane) > 0) {
                        while ($v = mysqli_fetch_assoc($vyprodane)) {
                            echo "<li><strong>" . htmlspecialchars($v['nazev']) . "</strong><br><span>Vyprodáno!</span></li>";
                        }
                    } else {
                        echo "<li>Vše je naskladněno.</li>";
                    }
                    ?>
                </ul>
            </div>

            <div class="doplnit-box">
                <h3>Doplnit stav skladu</h3>
                <form method="post" action="zpracuj.php" class="admin-form">
                    <input type="hidden" name="akce" value="doplnit">
                    <p>
                        <select name="id_knihy" required>
                            <option value="">-- Vyberte knihu --</option>
                            <?php
                            $vsechny = mysqli_query($conn, "SELECT id, nazev FROM knihy ORDER BY nazev ASC");
                            while ($k = mysqli_fetch_assoc($vsechny)) {
                                echo "<option value='" . $k['id'] . "'>" . htmlspecialchars($k['nazev']) . "</option>";
                            }
                            ?>
                        </select>
                    </p>
                    <p><input type="number" name="pocet" min="1" required placeholder="Počet kusů k naskladnění"></p>
                    <input type="submit" value="Aktualizovat">
                </form>
            </div>
        </div>
    </div>
</body>
</html>