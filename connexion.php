<?php
require_once 'includes/config.php';

$pageTitle = "Connexion";
$currentPage = "connexion";

// Si l'utilisateur est déjà connecté, redirection vers l'accueil
if (isLoggedIn()) {
    redirect('index.php');
}

$message = '';
$messageType = '';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation des données
    if (empty($login)) {
        $message = "Le login est requis.";
        $messageType = "error";
    } elseif (empty($password)) {
        $message = "Le mot de passe est requis.";
        $messageType = "error";
    } else {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare("SELECT id, login, prenom, nom, password FROM utilisateurs WHERE login = ?");
            $stmt->execute([$login]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_nom'] = $user['nom'];
                
                $message = "Connexion réussie ! Redirection en cours...";
                $messageType = "success";
                
                // Redirection vers l'accueil
                header("Refresh: 1; url=index.php");
            } else {
                $message = "Login ou mot de passe incorrect.";
                $messageType = "error";
            }
        } catch (PDOException $e) {
            $message = "Erreur lors de la connexion. Veuillez réessayer.";
            $messageType = "error";
        }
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
                    <li><a href="connexion.php" class="active">Connexion</a></li>
                    <li><a href="inscription.php">Inscription</a></li>
                </ul>
            </nav>
        </header>

        <main class="fade-in">
            <h1>Connexion</h1>
            
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="connexion.php" id="connexionForm">
                    <div class="form-group">
                        <label for="login">Login :</label>
                        <input type="text" 
                               id="login" 
                               name="login" 
                               value="<?php echo isset($_POST['login']) ? escapeHtml($_POST['login']) : ''; ?>" 
                               required 
                               placeholder="Nom d'utilisateur"
                               autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe :</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               placeholder="Mot de passe">
                    </div>
                    
                    <button type="submit" class="btn btn-full" id="submitBtn">
                        Se connecter
                    </button>
                </form>
                
                <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #333;">
                    <a href="inscription.php" class="btn btn-secondary">Créer un compte</a>
                </div>
                
                <!-- Compte de test -->
                <div style="text-align: center; margin-top: 20px; padding: 15px; background: rgba(20, 20, 20, 0.8); border-radius: 10px; border: 1px solid #333;">
                    <p style="font-size: 14px; color: #ccc; margin-bottom: 10px;">Compte de test :</p>
        </main>

        <footer>
            <p>&copy; 2025 Module de Connexion</p>
        </footer>
    </div>
</body>
</html>