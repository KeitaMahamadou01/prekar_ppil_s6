<?php
include 'ConnexionBD.php';
function modifierEmprunteur($nomUtilisateur, $nouveauNom, $nouveauPrenom, $nouveauEmail, $nouveauTelephone) {
    global $mysqli;

    // Requête SQL préparée pour modifier un emprunteur
    $sql = "UPDATE Utilisateur SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Lier les paramètres
        $stmt->bind_param("sssss", $nouveauNom, $nouveauPrenom, $nouveauEmail, $nouveauTelephone, $nomUtilisateur);

        // Exécuter la requête
        if ($stmt->execute()) {
            $stmt->close();
            return "Emprunteur modifié avec succès.";
        } else {
            $stmt->close();
            return "Erreur lors de la modification de l'emprunteur : " . $stmt->error;
        }
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function modifierLoueur($nomUtilisateur, $nouveauMontant, $nouveauRib) {
    global $mysqli;

    // Requête SQL préparée pour modifier un loueur
    $sql = "UPDATE Loueur SET montant = ?, rib = ? WHERE nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Lier les paramètres
        $stmt->bind_param("iss", $nouveauMontant, $nouveauRib, $nomUtilisateur);

        // Exécuter la requête
        if ($stmt->execute()) {
            $stmt->close();
            return "Loueur modifié avec succès.";
        } else {
            $stmt->close();
            return "Erreur lors de la modification du loueur : " . $stmt->error;
        }
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function modifierAdministrateur($nomUtilisateur, $nouveauMontant, $nouveauRib, $nouveauNom, $nouveauPrenom, $nouveauEmail, $nouveauTelephone) {
    global $mysqli;

    // Requête SQL préparée pour modifier un administrateur
    $sql = "UPDATE Administrateur SET montant = ?, rib = ?, nom = ?, prenom = ?, email = ?, telephone = ? WHERE nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Lier les paramètres
        $stmt->bind_param("iisssss", $nouveauMontant, $nouveauRib, $nouveauNom, $nouveauPrenom, $nouveauEmail, $nouveauTelephone, $nomUtilisateur);

        // Exécuter la requête
        if ($stmt->execute()) {
            $stmt->close();
            return "Administrateur modifié avec succès.";
        } else {
            $stmt->close();
            return "Erreur lors de la modification de l'administrateur : " . $stmt->error;
        }
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

function modifierJuriste($nomUtilisateur, $nouveauNom, $nouveauPrenom, $nouveauEmail, $nouveauTelephone) {
    global $mysqli;

    // Requête SQL préparée pour modifier un juriste
    $sql = "UPDATE Juriste SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Lier les paramètres
        $stmt->bind_param("sssss", $nouveauNom, $nouveauPrenom, $nouveauEmail, $nouveauTelephone, $nomUtilisateur);

        // Exécuter la requête
        if ($stmt->execute()) {
            $stmt->close();
            return "Juriste modifié avec succès.";
        } else {
            $stmt->close();
            return "Erreur lors de la modification du juriste : " . $stmt->error;
        }
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

?>