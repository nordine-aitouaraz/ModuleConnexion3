-- Base de données nordine-ait-ouaraz_module_connexion3
-- Créée le 5 octobre 2025 - Configuration Plesk

-- Sélection de la base de données (déjà créée sur Plesk)
USE `nordine-ait-ouaraz_module_connexion3`;

-- Structure de la table `utilisateurs`
CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(50) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion de l'utilisateur administrateur
-- Mot de passe 'admin' hashé avec password_hash()
INSERT INTO `utilisateurs` (`id`, `login`, `prenom`, `nom`, `password`) VALUES
(1, 'admin', 'admin', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Auto-increment pour l'ID
ALTER TABLE `utilisateurs` AUTO_INCREMENT = 2;