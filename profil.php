<?php
require_once 'includes/config.php';

$pageTitle = "Mon Profil";
$currentPage = "profil";

// Vérification que l'utilisateur est connecté
if (!isLoggedIn()) {
    redirect('connexion.php');
}

$message = '';
$messageType = '';

// Récupération des informations de l'utilisateur
try {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT login, prenom, nom FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        redirect('logout.php');
    }
} catch (PDOException $e) {
    $message = "Erreur lors de la récupération de vos informations.";
    $messageType = "error";
}

// Traitement du formulaire de modification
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
    
    // Validation du mot de passe (optionnel)
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
        }
        
        if ($password !== $confirm_password) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }
    }
    
    // Vérification si le login existe déjà (sauf pour l'utilisateur actuel)
    if (empty($errors) && $login !== $user['login']) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ? AND id != ?");
            $stmt->execute([$login, $_SESSION['user_id']]);
            
            if ($stmt->fetch()) {
                $errors[] = "Ce login est déjà utilisé par un autre utilisateur.";
            }
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la vérification du login.";
        }
    }
    
    // Si pas d'erreurs, mise à jour en base
    if (empty($errors)) {
        try {
            if (!empty($password)) {
                // Mise à jour avec mot de passe
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE utilisateurs SET login = ?, prenom = ?, nom = ?, password = ? WHERE id = ?");
                $stmt->execute([$login, $prenom, $nom, $hashedPassword, $_SESSION['user_id']]);
            } else {
                // Mise à jour sans mot de passe
                $stmt = $pdo->prepare("UPDATE utilisateurs SET login = ?, prenom = ?, nom = ? WHERE id = ?");
                $stmt->execute([$login, $prenom, $nom, $_SESSION['user_id']]);
            }
            
            // Mise à jour des variables de session
            $_SESSION['user_login'] = $login;
            $_SESSION['user_prenom'] = $prenom;
            $_SESSION['user_nom'] = $nom;
            
            // Mise à jour des données locales
            $user['login'] = $login;
            $user['prenom'] = $prenom;
            $user['nom'] = $nom;
            
            $message = "Vos informations ont été mises à jour avec succès !";
            $messageType = "success";
            
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la mise à jour. Veuillez réessayer.";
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
                    <li><a href="profil.php" class="active">Mon Profil</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin.php">Administration</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </header>

        <main class="fade-in">
            <h1>Mon Profil</h1>
            
            <div class="user-info">
                <h3>Bonjour <?php echo escapeHtml($user['prenom'] . ' ' . $user['nom']); ?></h3>
                <p>Login : <strong><?php echo escapeHtml($user['login']); ?></strong></p>
                <?php if (isAdmin()): ?>
                    <p><span style="color: #8a2be2;">Administrateur</span></p>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2>Modifier mes informations</h2>
                
                <form method="POST" action="profil.php" id="profilForm">
                    <div class="form-group">
                        <label for="login">Login :</label>
                        <input type="text" 
                               id="login" 
                               name="login" 
                               value="<?php echo escapeHtml($user['login']); ?>" 
                               required 
                               minlength="3"
                               placeholder="Nom d'utilisateur">
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom :</label>
                        <input type="text" 
                               id="prenom" 
                               name="prenom" 
                               value="<?php echo escapeHtml($user['prenom']); ?>" 
                               required
                               placeholder="Prénom">
                    </div>
                    
                    <div class="form-group">
                        <label for="nom">Nom :</label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               value="<?php echo escapeHtml($user['nom']); ?>" 
                               required
                               placeholder="Nom">
                    </div>
                    
                    <hr style="margin: 20px 0; border: none; border-top: 1px solid #333;">
                    
                    <div style="text-align: center; margin-bottom: 15px;">
                        <h4 style="color: #8a2be2;">Changer le mot de passe (optionnel)</h4>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Nouveau mot de passe :</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               minlength="6"
                               placeholder="Laisser vide pour ne pas changer">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmer :</label>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               minlength="6"
                               placeholder="Répéter le nouveau mot de passe">
                    </div>
                    
                    <button type="submit" class="btn btn-full">Sauvegarder</button>
                </form>
                
                <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #333;">
                    <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2025 Module de Connexion</p>
        </footer>
    </div>
</body>
</html>