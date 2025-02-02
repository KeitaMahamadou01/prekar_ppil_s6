<?php
include 'ConnexionBD.php';

function ajouterJuriste($username,$nom, $prenom,$email, $password,$sexe,$telephone,$adresse) {
    global $mysqli;
    global $mysqli;

    // Hacher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Préparer la requête SQL
    $sql = "INSERT INTO Juriste (nom_Utilisateur, nom, prenom, email, motDePasse, sexe, telephone, adresse) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("ssssssss", $username, $nom, $prenom, $email, $hashedPassword, $sexe, $telephone, $adresse);

        if ($stmt->execute()) {
            return "Juriste ajouté avec succès.";
        } else {
            return "Erreur lors de l'ajout du juriste: " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête: " . $mysqli->error;
    }

}
function ajouterAdministrateur($username, $nom, $prenom, $email, $password, $commission, $sexe, $telephone, $adresse) {
    global $mysqli;

    // Hacher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Requête préparée
    $sql = "INSERT INTO Administrateur (nom_Utilisateur, nom, prenom, email, motDePasse, commissionForfaitaire, sexe, telephone, adresse) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("sssssisds", $username, $nom, $prenom, $email, $hashedPassword, $commission, $sexe, $telephone, $adresse);

        if ($stmt->execute()) {
            return "Administrateur ajouté avec succès.";
        } else {
            return "Erreur lors de l'ajout de l'administrateur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function ajouterLoueur($username, $nom, $adresse, $telephone, $prenom, $email, $sexe, $password, $montant, $rib) {
    global $mysqli;

    // Hacher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Début de la transaction
    $mysqli->begin_transaction();

    try {
        // Ajouter l'utilisateur
        $sqlUtilisateur = "INSERT INTO Utilisateur (nom_Utilisateur, nom, adresse, telephone, prenom, email, sexe, motsDePasse) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $mysqli->prepare($sqlUtilisateur)) {
            $stmt->bind_param("ssssssss", $username, $nom, $adresse, $telephone, $prenom, $email, $sexe, $hashedPassword);
            $stmt->execute();
        }

        // Ajouter le loueur
        $sqlLoueur = "INSERT INTO Loueur (nom_Utilisateur, montant, rib) VALUES (?, ?, ?)";
        if ($stmt = $mysqli->prepare($sqlLoueur)) {
            $stmt->bind_param("sis", $username, $montant, $rib);
            $stmt->execute();
        }

        // Validation de la transaction
        $mysqli->commit();
        return "Utilisateur et loueur ajoutés avec succès.";
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $mysqli->rollback();
        return "Erreur lors de l'ajout de l'utilisateur ou du loueur : " . $e->getMessage();
    }
}
function ajouterEmprunteur($username, $nom, $adresse, $telephone, $prenom, $email, $sexe, $password) {
    global $mysqli;

    // Hacher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Début de la transaction
    $mysqli->begin_transaction();

    try {
        // Ajouter l'utilisateur
        $sqlUtilisateur = "INSERT INTO Utilisateur (nom_Utilisateur, nom, adresse, telephone, prenom, email, sexe, motsDePasse) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $mysqli->prepare($sqlUtilisateur)) {
            $stmt->bind_param("ssssssss", $username, $nom, $adresse, $telephone, $prenom, $email, $sexe, $hashedPassword);
            $stmt->execute();
        }

        // Ajouter l'emprunteur
        $sqlEmprunteur = "INSERT INTO Emprunteur (nom_Utilisateur) VALUES (?)";
        if ($stmt = $mysqli->prepare($sqlEmprunteur)) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
        }

        // Validation de la transaction
        $mysqli->commit();
        return "Utilisateur et emprunteur ajoutés avec succès.";
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $mysqli->rollback();
        return "Erreur lors de l'ajout de l'utilisateur ou de l'emprunteur : " . $e->getMessage();
    }
}
function infoLoueur($nomUtilisateur) {
    global $mysqli;

    // Requête SQL pour récupérer les informations du Loueur
    $sql = "SELECT L.nom_Utilisateur, L.montant, L.rib, U.nom, U.prenom, U.email, U.telephone, U.adresse 
            FROM Loueur L
            JOIN Utilisateur U ON L.nom_Utilisateur = U.nom_Utilisateur
            WHERE L.nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("s", $nomUtilisateur);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucun Loueur trouvé avec ce nom d'utilisateur.";
            }
        } else {
            return "Erreur lors de la récupération des informations du Loueur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}

function infoAdministrateur($nomUtilisateur) {
    global $mysqli;

    // Requête SQL pour récupérer les informations de l'Administrateur
    $sql = "SELECT A.nom_Utilisateur, A.commissionForfaitaire, U.nom, U.prenom, U.email, U.telephone, U.adresse 
            FROM Administrateur A
            JOIN Utilisateur U ON A.nom_Utilisateur = U.nom_Utilisateur
            WHERE A.nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("s", $nomUtilisateur);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucun Administrateur trouvé avec ce nom d'utilisateur.";
            }
        } else {
            return "Erreur lors de la récupération des informations de l'Administrateur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function infoJuriste($nomUtilisateur) {
    global $mysqli;

    // Requête SQL pour récupérer les informations du Juriste
    $sql = "SELECT J.nom_Utilisateur, U.nom, U.prenom, U.email, U.telephone, U.adresse 
            FROM Juriste J
            JOIN Utilisateur U ON J.nom_Utilisateur = U.nom_Utilisateur
            WHERE J.nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("s", $nomUtilisateur);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucun Juriste trouvé avec ce nom d'utilisateur.";
            }
        } else {
            return "Erreur lors de la récupération des informations du Juriste : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
function infoEmprunteur($nomUtilisateur) {
    global $mysqli;

    // Requête SQL pour récupérer les informations de l'Emprunteur
    $sql = "SELECT E.nom_Utilisateur, U.nom, U.prenom, U.email, U.telephone, U.adresse 
            FROM Emprunteur E
            JOIN Utilisateur U ON E.nom_Utilisateur = U.nom_Utilisateur
            WHERE E.nom_Utilisateur = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind des paramètres
        $stmt->bind_param("s", $nomUtilisateur);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc(); // Retourner les résultats sous forme de tableau associatif
            } else {
                return "Aucun Emprunteur trouvé avec ce nom d'utilisateur.";
            }
        } else {
            return "Erreur lors de la récupération des informations de l'Emprunteur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        return "Erreur de préparation de la requête : " . $mysqli->error;
    }
}
?>