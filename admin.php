<?php
require_once 'includes/config.php';

$pageTitle = "Administration";
$currentPage = "admin";

// Vérification que l'utilisateur est connecté et qu'il est admin
if (!isLoggedIn()) {
    redirect('connexion.php');
}

if (!isAdmin()) {
    redirect('index.php');
}

$message = '';
$messageType = '';

// Récupération de tous les utilisateurs
try {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT id, login, prenom, nom FROM utilisateurs ORDER BY id ASC");
    $stmt->execute();
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $message = "Erreur lors de la récupération des utilisateurs.";
    $messageType = "error";
    $users = [];
}

// Statistiques
$totalUsers = count($users);
$adminUsers = 0;
$regularUsers = 0;

foreach ($users as $user) {
    if ($user['login'] === 'admin') {
        $adminUsers++;
    } else {
        $regularUsers++;
    }
}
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
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="profil.php">Mon Profil</a></li>
                    <li><a href="admin.php" class="active">Administration</a></li>
                    <li><a href="logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </header>

        <main class="fade-in">
            <h1>Administration</h1>
            
            <div class="user-info">
                <h3>Espace Administrateur</h3>
                <p>Connecté en tant que : <?php echo escapeHtml($_SESSION['user_prenom']); ?></p>
            </div>
            
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <h2>Liste des utilisateurs (<?php echo $totalUsers; ?>)</h2>
            
            <?php if (empty($users)): ?>
                <div class="message info">
                    Aucun utilisateur trouvé dans la base de données.
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Login</th>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo escapeHtml($user['id']); ?></td>
                                    <td>
                                        <?php echo escapeHtml($user['login']); ?>
                                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                            <span style="background: #8a2be2; color: white; padding: 2px 6px; border-radius: 8px; font-size: 11px; margin-left: 5px;">Vous</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo escapeHtml($user['prenom']); ?></td>
                                    <td><?php echo escapeHtml($user['nom']); ?></td>
                                    <td>
                                        <?php if ($user['login'] === 'admin'): ?>
                                            <span style="background: #8a2be2; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px;">ADMIN</span>
                                        <?php else: ?>
                                            <span style="background: #333; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px;">USER</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                </div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
            </div>
        </main>

        <footer>
            <p>&copy; 2025 Module de Connexion</p>
        </footer>
    </div>
</body>
</html>