<?php


function query($link,$requete)
{
    if (!$resultat = mysqli_query($link, $requete)) {
        echo "Erreur SQL : " . mysqli_error($link) . "<br>";
        return false; // Continuer même en cas d'erreur
    }
    return $resultat;
}

$mysqli=mysqli_connect('127.0.0.1', 'root', '') or die("Erreur de connexion");

$base="Prekar_ppil";

$Sql="
	DROP DATABASE IF EXISTS $base;
    CREATE DATABASE $base;
    USE $base;
    CREATE TABLE Juriste(
       nom_Utilisateur VARCHAR(50),
       nom VARCHAR(50),
       prenom VARCHAR(50),
       email VARCHAR(50),
       motDePasse VARCHAR(50),
       sexe VARCHAR(50),
       telephone VARCHAR(50),
       adresse VARCHAR(50),
       PRIMARY KEY(nom_Utilisateur)
    );
    
    CREATE TABLE Administrateur(
       nom_Utilisateur VARCHAR(50),
       nom VARCHAR(50),
       prenom VARCHAR(50),
       email VARCHAR(50),
       motDePasse VARCHAR(50),
       commissionForfaitaire INT,
       sexe VARCHAR(50),
       telephone VARCHAR(50),
       adresse VARCHAR(50),
       PRIMARY KEY(nom_Utilisateur)
    );
    
    CREATE TABLE Abonnement(
       Id_Abonnement Int AUTO_INCREMENT,
       type VARCHAR(50),
       dateDebut VARCHAR(50) NOT NULL,
       dateFin VARCHAR(50) NOT NULL,
       PRIMARY KEY(Id_Abonnement)
    );
    
    CREATE TABLE Utilisateur(
        nom_Utilisateur VARCHAR(50),
        nom VARCHAR(50),
        adresse VARCHAR(50),
        telephone VARCHAR(50),
        prenom VARCHAR(50),
        email VARCHAR(50),
        sexe VARCHAR(50),
        motsDePasse VARCHAR(50),
        PRIMARY KEY(nom_Utilisateur)
    );

    
    CREATE TABLE Emprunteur(
       nom_Utilisateur VARCHAR(50),
       PRIMARY KEY(nom_Utilisateur),
       FOREIGN KEY(nom_Utilisateur) REFERENCES Utilisateur(nom_Utilisateur)
    );
    
    CREATE TABLE Loueur(
       nom_Utilisateur VARCHAR(50),
       montant INT,
       rib VARCHAR(55),
       PRIMARY KEY(nom_Utilisateur),
       FOREIGN KEY(nom_Utilisateur) REFERENCES Utilisateur(nom_Utilisateur)
    );
    
    CREATE TABLE Voiture(
       Id_Voiture Int AUTO_INCREMENT,
       marque VARCHAR(50),
       modele VARCHAR(50),
       immatriculation VARCHAR(50) NOT NULL,
       anneeMiseEnServic INT,
       nbPlaces INT,
       volumeCoffre VARCHAR(50),
       typeEssence VARCHAR(50),
       nom_Utilisateur VARCHAR(50) NOT NULL,
       PRIMARY KEY(Id_Voiture),
       FOREIGN KEY(nom_Utilisateur) REFERENCES Loueur(nom_Utilisateur)
    );
    
    CREATE TABLE OffreDeLocation(
       Id_OffreDeLocation Int AUTO_INCREMENT,
       debutDispo DATE NOT NULL,
       finDispo VARCHAR(50),
       prixMin INT NOT NULL,
       suspendue INT,
       nom_Utilisateur VARCHAR(50) NOT NULL,
       Id_Voiture INT NOT NULL,
       PRIMARY KEY(Id_OffreDeLocation),
       UNIQUE(Id_Voiture),
       FOREIGN KEY(nom_Utilisateur) REFERENCES Administrateur(nom_Utilisateur),
       FOREIGN KEY(Id_Voiture) REFERENCES Voiture(Id_Voiture)
    );
    
    CREATE TABLE Location(
       Id_Location Int AUTO_INCREMENT,
       dateDebut VARCHAR(50) NOT NULL,
       dateFin VARCHAR(50) NOT NULL,
       tarif FLOAT NOT NULL,
       kmParcourus INT NOT NULL,
       litige INT NOT NULL,
       nom_Utilisateur VARCHAR(50) NOT NULL,
       nom_Utilisateur_1 VARCHAR(50) NOT NULL,
       nom_Utilisateur_2 VARCHAR(50) NOT NULL,
       Id_OffreDeLocation INT NOT NULL,
       PRIMARY KEY(Id_Location),
       FOREIGN KEY(nom_Utilisateur) REFERENCES Emprunteur(nom_Utilisateur),
       FOREIGN KEY(nom_Utilisateur_1) REFERENCES Administrateur(nom_Utilisateur),
       FOREIGN KEY(nom_Utilisateur_2) REFERENCES Juriste(nom_Utilisateur),
       FOREIGN KEY(Id_OffreDeLocation) REFERENCES OffreDeLocation(Id_OffreDeLocation)
    );
    CREATE TABLE souscrit(
        nom_Utilisateur VARCHAR(50),
        Id_Abonnement INT,
        PRIMARY KEY(nom_Utilisateur, Id_Abonnement),
        FOREIGN KEY(nom_Utilisateur) REFERENCES Utilisateur(nom_Utilisateur),
        FOREIGN KEY(Id_Abonnement) REFERENCES Abonnement(Id_Abonnement)
    );
     
    CREATE TABLE Favoris(
       Id_OffreDeLocation INT,
       nom_Utilisateur VARCHAR(50),
       PRIMARY KEY(Id_OffreDeLocation, nom_Utilisateur),
       FOREIGN KEY(Id_OffreDeLocation) REFERENCES OffreDeLocation(Id_OffreDeLocation),
       FOREIGN KEY(nom_Utilisateur) REFERENCES Emprunteur(nom_Utilisateur)
    );

		";
foreach(explode(';',$Sql) as $Requete){
    $Requete = trim($Requete);
    if(!empty($Requete)){
        if (!query($mysqli, $Requete)) {
            echo "Erreur dans la requête : $Requete<br>";
        }
    }
}

mysqli_close($mysqli);

