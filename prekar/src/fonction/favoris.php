<?php
include 'ConnexionBD.php';

function enleverOffreDesFavoris($nomUtilisateur, $idOffreDeLocation) {
    global $mysqli;

    // Requête SQL préparée pour supprimer l'offre de location des favoris
    $sql = "DELETE FROM Favoris WHERE nom_Utilisateur = ? AND Id_OffreDeLocation = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Lier les paramètres
        $stmt->bind_param("si", $nomUtilisateur, $idOffreDeLocation);

        // Exécuter la requête
        if ($stmt->execute()) {
            $stmt->close();
            return "Offre de location retirée des favoris avec succès.";
        } else {
            $stmt->close();
            return "Erreur lors de la suppression de l'offre des favoris : " . $stmt->error;
        }
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function infoFavori($nomUtilisateur) {
    global $mysqli;

    // Requête SQL pour récupérer les informations des Favoris par nom d'utilisateur
    $sql = "SELECT F.Id_OffreDeLocation, F.nom_Utilisateur, O.debutDispo, O.finDispo, O.prixMin, O.suspendue
            FROM Favoris F
            JOIN OffreDeLocation O ON F.Id_OffreDeLocation = O.Id_OffreDeLocation
            WHERE F.nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("s", $nomUtilisateur);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_all(MYSQLI_ASSOC); // Retourner tous les résultats sous forme de tableau associatif
            } else {
                return "Aucun favori trouvé pour cet utilisateur.";
            }
        } else {
            return "Erreur lors de la récupération des informations du favori : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function ajouterFavori($idOffreDeLocation, $nomUtilisateur) {
    global $mysqli;

    // Requête SQL préparée
    $sql = "INSERT INTO Favoris (Id_OffreDeLocation, nom_Utilisateur) 
            VALUES (?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres : s = string, i = integer
        $stmt->bind_param("is", $idOffreDeLocation, $nomUtilisateur);

        if ($stmt->execute()) {
            return "Offre de location ajoutée aux favoris avec succès.";
        } else {
            return "Erreur lors de l'ajout aux favoris : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
?>