<?php
// Verbinding met de database
$host = "localhost";
$gebruiker = "root";
$wachtwoord = "";
$database = "bieb";
 
$conn = new PDO("mysql:host=$host;dbname=$database", $gebruiker, $wachtwoord);
?>
 