<?php
require_once 'includes/config.php';

$pageTitle = "Inscription";
$currentPage = "inscription";

// Si l'utilisateur est déjà connecté, redirection vers l'accueil
if (isLoggedIn()) {
    redirect('index.php');
}

$message = '';
$messageType = '';

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation des données
    $errors = [];
    
    if (empty($login)) {
        $errors[] = "Le login est requis.";
    } elseif (strlen($login) < 3) {
        $errors[] = "Le login doit contenir au moins 3 caractères.";
    }
    
    if (empty($prenom)) {
        $errors[] = "Le prénom est requis.";
    }
    
    if (empty($nom)) {
        $errors[] = "Le nom est requis.";
    }
    
    if (empty($password)) {
        $errors[] = "Le mot de passe est requis.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    
    // Vérification si le login existe déjà
    if (empty($errors)) {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ?");
            $stmt->execute([$login]);
            
            if ($stmt->fetch()) {
                $errors[] = "Ce login est déjà utilisé.";
            }
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la vérification du login.";
        }
    }
    
    // Si pas d'erreurs, insertion en base
    if (empty($errors)) {
        try {
            $pdo = getConnection();
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (login, prenom, nom, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$login, $prenom, $nom, $hashedPassword]);
            
            $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            $messageType = "success";
            
            // Redirection vers la page de connexion après 2 secondes
            header("Refresh: 2; url=connexion.php");
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'inscription. Veuillez réessayer.";
        }
    }
    
    if (!empty($errors)) {
        $message = implode('<br>', $errors);
        $messageType = "error";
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
                    <li><a href="connexion.php">Connexion</a></li>
                    <li><a href="inscription.php" class="active">Inscription</a></li>
                </ul>
            </nav>
        </header>

        <main class="fade-in">
            <h1>Inscription</h1>
            
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="inscription.php" id="inscriptionForm">
                    <div class="form-group">
                        <label for="login">Login :</label>
                        <input type="text" 
                               id="login" 
                               name="login" 
                               value="<?php echo isset($_POST['login']) ? escapeHtml($_POST['login']) : ''; ?>" 
                               required 
                               minlength="3"
                               placeholder="Nom d'utilisateur">
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom :</label>
                        <input type="text" 
                               id="prenom" 
                               name="prenom" 
                               value="<?php echo isset($_POST['prenom']) ? escapeHtml($_POST['prenom']) : ''; ?>" 
                               required
                               placeholder="Prénom">
                    </div>
                    
                    <div class="form-group">
                        <label for="nom">Nom :</label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               value="<?php echo isset($_POST['nom']) ? escapeHtml($_POST['nom']) : ''; ?>" 
                               required
                               placeholder="Nom">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe :</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               minlength="6"
                               placeholder="Au moins 6 caractères">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmer :</label>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               required 
                               minlength="6"
                               placeholder="Répéter le mot de passe">
                    </div>
                    
                    <button type="submit" class="btn btn-full">Créer le compte</button>
                </form>
                
                <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #333;">
                    <a href="connexion.php" class="btn btn-secondary">Déjà un compte ?</a>
                </div>
            </div>
        <footer>
            <p>&copy; 2025 Module de Connexion</p>
        </footer>
    </div>
</body>
</html>