-- Désactiver la vérification des clés étrangères
SET FOREIGN_KEY_CHECKS=0;

-- Vérifier et ajouter la colonne administrateur_id dans permis si elle n'existe pas
ALTER TABLE permis ADD COLUMN IF NOT EXISTS administrateur_id INT DEFAULT NULL;

-- Vérifier et ajouter la colonne administrateur_id dans offre_de_location si elle n'existe pas
ALTER TABLE offre_de_location ADD COLUMN IF NOT EXISTS administrateur_id INT DEFAULT NULL;

-- Vérifier et ajouter la colonne juriste_id dans location si elle n'existe pas
ALTER TABLE location ADD COLUMN IF NOT EXISTS juriste_id INT DEFAULT NULL;

-- Réactiver la vérification des clés étrangères
SET FOREIGN_KEY_CHECKS=1; 