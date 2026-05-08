<?php
$conn = mysqli_connect("localhost", "root", "", "prodejna_knih");

if (!$conn) {
    die("Chyba připojení k databázi: " . mysqli_connect_error());
}
?>