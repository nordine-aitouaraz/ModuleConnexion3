<?php
require_once 'includes/config.php';

$pageTitle = "Accueil";
$currentPage = "index";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escapeHtml($pageTitle); ?> - Module de Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="fade-in">
            <nav>
                <a href="index.php" class="logo">ModuleConnexion</a>
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">Accueil</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="profil.php" class="<?php echo $currentPage === 'profil' ? 'active' : ''; ?>">Mon Profil</a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="admin.php" class="<?php echo $currentPage === 'admin' ? 'active' : ''; ?>">Administration</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="connexion.php" class="<?php echo $currentPage === 'connexion' ? 'active' : ''; ?>">Connexion</a></li>
                        <li><a href="inscription.php" class="<?php echo $currentPage === 'inscription' ? 'active' : ''; ?>">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <main class="fade-in">
            <h1>Module de Connexion</h1>
            
            <?php if (isLoggedIn()): ?>
                <div class="user-info">
                    <h3>Bonjour <?php echo escapeHtml($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']); ?></h3>
                    <p>Connecté en tant que : <strong><?php echo escapeHtml($_SESSION['user_login']); ?></strong></p>
                    <?php if (isAdmin()): ?>
                        <p><span style="color: #8a2be2;">Administrateur</span></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin: 40px 0;">
                    <a href="connexion.php" class="btn" style="margin-right: 15px;">Connexion</a>
                    <a href="inscription.php" class="btn btn-secondary">Inscription</a>
                </div>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; 2025 Module de Connexion</p>
        </footer>
    </div>
</body>
</html>