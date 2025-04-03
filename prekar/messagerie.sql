-- Suppression des contraintes et tables existantes si elles existent
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS message;
DROP TABLE IF EXISTS conversation_utilisateur;
DROP TABLE IF EXISTS conversation;

SET FOREIGN_KEY_CHECKS=1;

-- Création de la table conversation
CREATE TABLE conversation (
    id INT AUTO_INCREMENT NOT NULL, 
    createur_id INT NOT NULL, 
    sujet VARCHAR(255) NOT NULL, 
    created_at DATETIME NOT NULL, 
    statut VARCHAR(255) DEFAULT NULL, 
    INDEX IDX_8A8E26E973A201E5 (createur_id), 
    PRIMARY KEY(id)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`;

-- Création de la table conversation_utilisateur (table pivot pour la relation many-to-many)
CREATE TABLE conversation_utilisateur (
    conversation_id INT NOT NULL, 
    utilisateur_id INT NOT NULL, 
    INDEX IDX_F3031EC39AC0396 (conversation_id), 
    INDEX IDX_F3031EC3FB88E14F (utilisateur_id), 
    PRIMARY KEY(conversation_id, utilisateur_id)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`;

-- Création de la table message
CREATE TABLE message (
    id INT AUTO_INCREMENT NOT NULL, 
    expediteur_id INT NOT NULL, 
    destinataire_id INT NOT NULL, 
    conversation_id INT NOT NULL, 
    contenu VARCHAR(255) NOT NULL, 
    lu TINYINT(1) NOT NULL, 
    created_at DATETIME NOT NULL, 
    INDEX IDX_B6BD307F10335F61 (expediteur_id), 
    INDEX IDX_B6BD307FA4F84F6E (destinataire_id), 
    INDEX IDX_B6BD307F9AC0396 (conversation_id), 
    PRIMARY KEY(id)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`;

-- Ajout des contraintes de clés étrangères
ALTER TABLE conversation 
ADD CONSTRAINT FK_8A8E26E973A201E5 FOREIGN KEY (createur_id) REFERENCES utilisateur (id);

ALTER TABLE conversation_utilisateur 
ADD CONSTRAINT FK_F3031EC39AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id) ON DELETE CASCADE;
ALTER TABLE conversation_utilisateur 
ADD CONSTRAINT FK_F3031EC3FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE;

ALTER TABLE message 
ADD CONSTRAINT FK_B6BD307F10335F61 FOREIGN KEY (expediteur_id) REFERENCES utilisateur (id);
ALTER TABLE message 
ADD CONSTRAINT FK_B6BD307FA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES utilisateur (id);
ALTER TABLE message 
ADD CONSTRAINT FK_B6BD307F9AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id); 