<?php
include 'ConnexionBD.php';
function ajouterOffreDeLocation($debutDispo, $finDispo, $prixMin, $suspendue, $nomUtilisateur, $idVoiture) {
    global $mysqli;

    // Requête SQL préparée
    $sql = "INSERT INTO OffreDeLocation (debutDispo, finDispo, prixMin, suspendue, nom_Utilisateur, Id_Voiture) 
            VALUES (?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres avec types : s = string, i = integer, b = boolean
        $stmt->bind_param("ssisis", $debutDispo, $finDispo, $prixMin, $suspendue, $nomUtilisateur, $idVoiture);

        if ($stmt->execute()) {
            return "Offre de location ajoutée avec succès.";
        } else {
            return "Erreur lors de l'ajout de l'offre de location : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function infoOffreDeLocation($idOffreDeLocation) {
    global $mysqli;

    // Requête SQL pour récupérer les informations de l'Offre de Location
    $sql = "SELECT O.Id_OffreDeLocation, O.debutDispo, O.finDispo, O.prixMin, O.suspendue, O.nom_Utilisateur, O.Id_Voiture, 
                   V.marque, V.modele, V.immatriculation
            FROM OffreDeLocation O
            JOIN Voiture V ON O.Id_Voiture = V.Id_Voiture
            WHERE O.Id_OffreDeLocation = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("i", $idOffreDeLocation);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucune offre de location trouvée avec cet ID.";
            }
        } else {
            return "Erreur lors de la récupération des informations de l'offre de location : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function modifierOffre($idOffre, $nouveauxDonnees) {
    global $mysqli;

    // Vérifier si les données nécessaires sont présentes dans le tableau
    if (!isset($nouveauxDonnees['debutDispo']) || !isset($nouveauxDonnees['finDispo']) ||
        !isset($nouveauxDonnees['prixMin']) || !isset($nouveauxDonnees['suspendue']) ||
        !isset($nouveauxDonnees['nom_Utilisateur']) || !isset($nouveauxDonnees['Id_Voiture'])) {
        return "Toutes les données nécessaires ne sont pas fournies.";
    }

    // Extraire les nouvelles données du tableau
    $debutDispo = $nouveauxDonnees['debutDispo'];
    $finDispo = $nouveauxDonnees['finDispo'];
    $prixMin = $nouveauxDonnees['prixMin'];
    $suspendue = $nouveauxDonnees['suspendue'];
    $nom_Utilisateur = $nouveauxDonnees['nom_Utilisateur'];
    $Id_Voiture = $nouveauxDonnees['Id_Voiture'];

    // Requête SQL préparée pour modifier l'offre de location
    $sql = "UPDATE OffreDeLocation 
            SET debutDispo = ?, finDispo = ?, prixMin = ?, suspendue = ?, 
                nom_Utilisateur = ?, Id_Voiture = ? 
            WHERE Id_OffreDeLocation = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Lier les paramètres
        $stmt->bind_param("ssissii", $debutDispo, $finDispo, $prixMin, $suspendue, $nom_Utilisateur, $Id_Voiture, $idOffre);

        // Exécuter la requête
        if ($stmt->execute()) {
            $stmt->close();
            return "Offre de location mise à jour avec succès.";
        } else {
            $stmt->close();
            return "Erreur lors de la mise à jour de l'offre : " . $stmt->error;
        }
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
?>