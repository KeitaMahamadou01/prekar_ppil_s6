<?php
include 'ConnexionBD.php';
function connexionAdministrateur($username, $password) {
global $mysqli;

// Initialiser la variable $hashedPassword avant de l'utiliser
$hashedPassword = null;  // Initialisation explicite

// Requête SQL pour récupérer le mot de passe haché de l'administrateur
$sql = "SELECT motsDePasse FROM Administrateur WHERE nom_Utilisateur = ?";

if ($stmt = $mysqli->prepare($sql)) {
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
$stmt->store_result();
if ($stmt->num_rows == 1) {
$stmt->bind_result($hashedPassword);
$stmt->fetch();

// Vérification si le mot de passe est correctement récupéré
if (!empty($hashedPassword)) {
// Vérification du mot de passe avec password_verify
if (password_verify($password, $hashedPassword)) {
return "Connexion réussie en tant qu'administrateur.";
} else {
return "Mot de passe incorrect.";
}
} else {
return "Le mot de passe n'est pas défini dans la base de données pour cet utilisateur.";
}
} else {
return "Aucun administrateur trouvé avec ce nom d'utilisateur.";
}
} else {
return "Erreur lors de la connexion : " . $stmt->error;
}

$stmt->close();
} else {
return "Erreur de préparation de la requête : " . $mysqli->error;
}
}

function connexionLoueur($username, $password) {
global $mysqli;

// Initialiser la variable $hashedPassword avant de l'utiliser
$hashedPassword = null;  // Initialisation explicite

// Requête SQL pour récupérer le mot de passe haché du loueur
$sql = "SELECT motsDePasse FROM Loueur WHERE nom_Utilisateur = ?";

if ($stmt = $mysqli->prepare($sql)) {
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
$stmt->store_result();
if ($stmt->num_rows == 1) {
$stmt->bind_result($hashedPassword);
$stmt->fetch();

// Vérification si le mot de passe est correctement récupéré
if (!empty($hashedPassword)) {
// Vérification du mot de passe avec password_verify
if (password_verify($password, $hashedPassword)) {
return "Connexion réussie en tant que loueur.";
} else {
return "Mot de passe incorrect.";
}
} else {
return "Le mot de passe n'est pas défini dans la base de données pour cet utilisateur.";
}
} else {
return "Aucun loueur trouvé avec ce nom d'utilisateur.";
}
} else {
return "Erreur lors de la connexion : " . $stmt->error;
}

$stmt->close();
} else {
return "Erreur de préparation de la requête : " . $mysqli->error;
}
}
function connexionEmprunteur($username, $password) {
global $mysqli;

// Initialiser la variable $hashedPassword avant de l'utiliser
$hashedPassword = null;  // Initialisation explicite

// Requête SQL pour récupérer le mot de passe haché de l'emprunteur
$sql = "SELECT motsDePasse FROM Emprunteur WHERE nom_Utilisateur = ?";

if ($stmt = $mysqli->prepare($sql)) {
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
$stmt->store_result();
if ($stmt->num_rows == 1) {
$stmt->bind_result($hashedPassword);
$stmt->fetch();

// Vérification si le mot de passe est correctement récupéré
if (!empty($hashedPassword)) {
// Vérification du mot de passe avec password_verify
if (password_verify($password, $hashedPassword)) {
return "Connexion réussie en tant qu'emprunteur.";
} else {
return "Mot de passe incorrect.";
}
} else {
return "Le mot de passe n'est pas défini dans la base de données pour cet utilisateur.";
}
} else {
return "Aucun emprunteur trouvé avec ce nom d'utilisateur.";
}
} else {
return "Erreur lors de la connexion : " . $stmt->error;
}

$stmt->close();
} else {
return "Erreur de préparation de la requête : " . $mysqli->error;
}
}
function connexionJuriste($username, $password) {
global $mysqli;

// Initialiser la variable $hashedPassword avant de l'utiliser
$hashedPassword = null;  // Initialisation explicite

// Requête SQL pour récupérer le mot de passe haché du juriste
$sql = "SELECT motsDePasse FROM Juriste WHERE nom_Utilisateur = ?";

if ($stmt = $mysqli->prepare($sql)) {
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
$stmt->store_result();
if ($stmt->num_rows == 1) {
$stmt->bind_result($hashedPassword);
$stmt->fetch();

// Vérification si le mot de passe est correctement récupéré
if (!empty($hashedPassword)) {
// Vérification du mot de passe avec password_verify
if (password_verify($password, $hashedPassword)) {
return "Connexion réussie en tant que juriste.";
} else {
return "Mot de passe incorrect.";
}
} else {
return "Le mot de passe n'est pas défini dans la base de données pour cet utilisateur.";
}
} else {
return "Aucun juriste trouvé avec ce nom d'utilisateur.";
}
} else {
return "Erreur lors de la connexion : " . $stmt->error;
}

$stmt->close();
} else {
return "Erreur de préparation de la requête : " . $mysqli->error;
}
}
?>