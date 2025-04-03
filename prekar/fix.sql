-- Vérifier et ajouter la colonne administrateur_id dans permis
ALTER TABLE permis ADD COLUMN administrateur_id INT DEFAULT NULL; 