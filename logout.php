<?php
session_start();

// Zde si nastavíš přihlašovací údaje pro administrátora
$spravne_jmeno = "admin";
$spravne_heslo = "tajneheslo123";

if (isset($_POST['admin_jmeno']) && isset($_POST['admin_heslo'])) {
    if ($_POST['admin_jmeno'] === $spravne_jmeno && $_POST['admin_heslo'] === $spravne_heslo) {
        $_SESSION['admin_prihlasen'] = true;
        $_SESSION['zprava'] = "Byl jste úspěšně přihlášen do administrace.";
    } else {
        $_SESSION['zprava'] = "Špatné jméno nebo heslo!";
    }
}

// Přesměrujeme zpět s kotvou, aby stránka sjela rovnou na administraci
header("Location: index.php#administrace");
exit;
?>