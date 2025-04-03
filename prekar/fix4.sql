-- Ajouter la colonne terminer dans location
ALTER TABLE location ADD COLUMN terminer TINYINT(1) NOT NULL DEFAULT 0; 