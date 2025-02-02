<?php
// Connexion à la base de données
$mysqli=mysqli_connect('127.0.0.1', 'root', '',"Prekar_ppil") or die("Erreur de connexion");


if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}
?>