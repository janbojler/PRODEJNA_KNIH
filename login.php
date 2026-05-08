<?php
session_start();

// Pokud je už přihlášen, vyhodíme ho rovnou do adminu
if (isset($_SESSION['admin_prihlasen'])) {
    header("Location: admin.php");
    exit;
}

// Zpracování přihlášení, pokud formulář odešle data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $spravne_jmeno = "admin";
    $spravne_heslo = "1234";

    if ($_POST['jmeno'] === $spravne_jmeno && $_POST['heslo'] === $spravne_heslo) {
        $_SESSION['admin_prihlasen'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $chyba = "Neplatné údaje!";
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-page-card">
        <div class="logo" style="text-align:center; margin-bottom: 20px;">Prodejna <span>Knih</span></div>
        <h2 style="text-align:center; margin-bottom: 30px; color:#f39c12;">Vstup do skladu</h2>
        
        <?php if(isset($chyba)) echo "<p style='color:#e74c3c; text-align:center; margin-bottom:15px;'>$chyba</p>"; ?>

        <form method="post">
            <p>
                <label>Jméno (admin):</label>
                <input type="text" name="jmeno" required>
            </p>
            <p>
                <label>Heslo (1234):</label>
                <input type="password" name="heslo" required>
            </p>
            <input type="submit" value="PŘIHLÁSIT SE" style="background:#f39c12; color:#111; margin-top:20px;">
        </form>
        <div style="text-align:center; margin-top:20px;"><a href="index.php" style="color:#888;">Zpět na e-shop</a></div>
    </div>
</body>
</html>