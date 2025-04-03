-- Ajouter la colonne ban à la table utilisateur
ALTER TABLE utilisateur ADD COLUMN ban TINYINT(1) DEFAULT 0; 