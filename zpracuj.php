<?php
session_start();
require "db.php";

if (isset($_POST['akce'])) {
    $akce = $_POST['akce'];

    // 1. PŘIDÁNÍ DO KOŠÍKU
    if ($akce === 'do_kosiku') {
        $id = (int)$_POST['id_knihy'];
        
        // Vytvoříme košík v session, pokud neexistuje
        if (!isset($_SESSION['kosik'])) {
            $_SESSION['kosik'] = [];
        }
        
        // Přidáme 1 kus
        if (isset($_SESSION['kosik'][$id])) {
            $_SESSION['kosik'][$id]++;
        } else {
            $_SESSION['kosik'][$id] = 1;
        }
        
        $_SESSION['zprava'] = "Kniha byla přidána do košíku.";
        header("Location: index.php");
        exit;
    }

    // 2. DOKONČENÍ OBJEDNÁVKY Z KOŠÍKU
    elseif ($akce === 'dokoncit_objednavku') {
        $jmeno = htmlspecialchars($_POST['jmeno']);
        $email = htmlspecialchars($_POST['email']);
        $adresa = htmlspecialchars($_POST['adresa']);
        $celkova_cena = 0;

        // Projdeme košík, sečteme cenu a ODEČTEME SKLAD!
        foreach ($_SESSION['kosik'] as $id_knihy => $mnozstvi) {
            $dotaz = mysqli_query($conn, "SELECT cena, skladem FROM knihy WHERE id = $id_knihy");
            $kniha = mysqli_fetch_assoc($dotaz);
            
            if ($kniha && $kniha['skladem'] >= $mnozstvi) {
                $celkova_cena += ($kniha['cena'] * $mnozstvi);
                // Snížení skladu
                mysqli_query($conn, "UPDATE knihy SET skladem = skladem - $mnozstvi WHERE id = $id_knihy");
            }
        }

        // Uložení faktury do DB
        $stmt = mysqli_prepare($conn, "INSERT INTO objednavky_eshop (jmeno, email, adresa, celkova_cena) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $jmeno, $email, $adresa, $celkova_cena);
        mysqli_stmt_execute($stmt);

        // Vyprázdnění košíku po nákupu
        unset($_SESSION['kosik']);
        
        $_SESSION['zprava'] = "Děkujeme za nákup! Vaše objednávka (celkem $celkova_cena Kč) se zpracovává.";
        header("Location: index.php");
        exit;
    }

    // 3. NASKLADNĚNÍ (ADMIN)
    elseif ($akce === 'doplnit') {
        if (!isset($_SESSION['admin_prihlasen'])) {
            header("Location: login.php"); exit;
        }
        $id = (int)$_POST['id_knihy'];
        $pocet = (int)$_POST['pocet'];
        mysqli_query($conn, "UPDATE knihy SET skladem = skladem + $pocet WHERE id = $id");
        $_SESSION['zprava'] = "Sklad úspěšně doplněn.";
        header("Location: admin.php");
        exit;
    }
}
?>