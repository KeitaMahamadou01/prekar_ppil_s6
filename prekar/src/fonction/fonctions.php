<?php
include 'ConnexionBD.php';
include 'Utilisateur.php';
include 'favoris.php';
include 'ConnexionUtilisateur.php';
include 'Offre.php';


function ajouterAbonnement($type, $dateDebut, $dateFin) {
    global $mysqli;

    // Requête SQL préparée
    $sql = "INSERT INTO Abonnement (type, dateDebut, dateFin) VALUES (?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("sss", $type, $dateDebut, $dateFin);

        if ($stmt->execute()) {
            return "Abonnement ajouté avec succès.";
        } else {
            return "Erreur lors de l'ajout de l'abonnement : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

function ajouterVoiture($marque, $modele, $immatriculation, $anneeMiseEnService, $nbPlaces, $volumeCoffre, $typeEssence, $nomUtilisateur) {
    global $mysqli;

    // Requête SQL préparée
    $sql = "INSERT INTO Voiture (marque, modele, immatriculation, anneeMiseEnServic, nbPlaces, volumeCoffre, typeEssence, nom_Utilisateur) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("sssiiiss", $marque, $modele, $immatriculation, $anneeMiseEnService, $nbPlaces, $volumeCoffre, $typeEssence, $nomUtilisateur);

        if ($stmt->execute()) {
            return "Voiture ajoutée avec succès.";
        } else {
            return "Erreur lors de l'ajout de la voiture : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function ajouterLocation($dateDebut, $dateFin, $tarif, $kmParcourus, $litige, $nomUtilisateur, $nomUtilisateur1, $nomUtilisateur2, $idOffreDeLocation) {
    global $mysqli;

    // Requête SQL préparée
    $sql = "INSERT INTO Location (dateDebut, dateFin, tarif, kmParcourus, litige, nom_Utilisateur, nom_Utilisateur_1, nom_Utilisateur_2, Id_OffreDeLocation) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres avec types : s = string, i = integer, d = decimal, b = boolean
        $stmt->bind_param("ssdisssss", $dateDebut, $dateFin, $tarif, $kmParcourus, $litige, $nomUtilisateur, $nomUtilisateur1, $nomUtilisateur2, $idOffreDeLocation);

        if ($stmt->execute()) {
            return "Location ajoutée avec succès.";
        } else {
            return "Erreur lors de l'ajout de la location : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

function ajouterSouscription($nomUtilisateur, $idAbonnement) {
    global $mysqli;

    // Requête SQL préparée
    $sql = "INSERT INTO souscrit (nom_Utilisateur, Id_Abonnement) 
            VALUES (?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres : s = string, i = integer
        $stmt->bind_param("si", $nomUtilisateur, $idAbonnement);

        if ($stmt->execute()) {
            return "Abonnement ajouté avec succès.";
        } else {
            return "Erreur lors de l'ajout de l'abonnement : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}


function infoLocation($idLocation) {
    global $mysqli;

    // Requête SQL pour récupérer les informations de la Location
    $sql = "SELECT L.Id_Location, L.dateDebut, L.dateFin, L.tarif, L.kmParcourus, L.litige, 
                   L.nom_Utilisateur, L.nom_Utilisateur_1, L.nom_Utilisateur_2, 
                   O.debutDispo, O.finDispo, O.prixMin
            FROM Location L
            JOIN OffreDeLocation O ON L.Id_OffreDeLocation = O.Id_OffreDeLocation
            WHERE L.Id_Location = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("i", $idLocation);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucune location trouvée avec cet ID.";
            }
        } else {
            return "Erreur lors de la récupération des informations de la location : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function infoVoiture($idVoiture) {
    global $mysqli;

    // Requête SQL pour récupérer les informations de la Voiture
    $sql = "SELECT V.Id_Voiture, V.marque, V.modele, V.immatriculation, V.anneeMiseEnServic, 
                   V.nbPlaces, V.volumeCoffre, V.typeEssence, L.nom_Utilisateur
            FROM Voiture V
            JOIN Loueur L ON V.nom_Utilisateur = L.nom_Utilisateur
            WHERE V.Id_Voiture = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("i", $idVoiture);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucune voiture trouvée avec cet ID.";
            }
        } else {
            return "Erreur lors de la récupération des informations de la voiture : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

function infoSouscrit($nomUtilisateur) {
    global $mysqli;

    // Requête SQL pour récupérer les informations de la Souscription par nom d'utilisateur
    $sql = "SELECT S.nom_Utilisateur, S.Id_Abonnement, A.type, A.dateDebut, A.dateFin
            FROM souscrit S
            JOIN Abonnement A ON S.Id_Abonnement = A.Id_Abonnement
            WHERE S.nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("s", $nomUtilisateur);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_all(MYSQLI_ASSOC); // Retourner tous les résultats sous forme de tableau associatif
            } else {
                return "Aucune souscription trouvée pour cet utilisateur.";
            }
        } else {
            return "Erreur lors de la récupération des informations de la souscription : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

function donneesUtilisateur($username){
    global $mysqli;
    $sqlDonnesUser = "SELECT nom, prenom, adresse_mail, num_telephone, adresse, code_postale, ville, dateNaissance, sexe
                      FROM authentification WHERE nom_utilisateur='" . $mysqli->real_escape_string($username) . "'";
    $resultat = $mysqli->query($sqlDonnesUser);
    if ($resultat) {
        if($ligne = mysqli_fetch_assoc($resultat)) {
            $donnees = array( 'nom' => $ligne['nom'],
                              'prenom' => $ligne['prenom'],
                              'adresse_mail' => $ligne['adresse_mail'],
                              'num_telephone' => $ligne['num_telephone'],
                              'adresse' => $ligne['adresse'],
                              'code_postal' => $ligne['code_postale'],
                              'ville' => $ligne['ville'],
                              'dateNaissance' => $ligne['dateNaissance'],
                              'sexe' => $ligne['sexe'],
            );
        }
        return $donnees;
    }else{
        echo "Erreur SQL : " . mysqli_error($mysqli) . "<br>";
        return [];
    }
}

function modifDonneesUtilisateur($username,$donnees){
    global $mysqli;
    $sqlModifUser = "UPDATE authentification SET nom = '" .$mysqli->real_escape_string($donnees['nom']).
                                                 "', prenom = '".$mysqli->real_escape_string($donnees['prenom']).
                                                 "', adresse_mail = '".$mysqli->real_escape_string($donnees['adresse_mail']).
                                                 "', num_telephone = '".$mysqli->real_escape_string($donnees['num_telephone']).
                                                 "', adresse = '".$mysqli->real_escape_string($donnees['adresse']).
                                                 "', code_postale = '".$mysqli->real_escape_string($donnees['code_postal']).
                                                 "', ville = '".$mysqli->real_escape_string($donnees['ville']).
                                                 "', dateNaissance = '".$mysqli->real_escape_string($donnees['dateNaissance']).
                                                 "', sexe = '".$mysqli->real_escape_string($donnees['sexe'])."'
                     WHERE nom_utilisateur='" . $mysqli->real_escape_string($username) . "'";
    if($mysqli->query($sqlModifUser)){
        return true;
    }
    return false;
}

?>
