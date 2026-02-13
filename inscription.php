<?php
require 'includes/db.php';
require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['motdepasse'] ?? '';
    $mdp_conf = $_POST['motdepasse_conf'] ?? '';

    if ($email === '' || $mdp === '' || $mdp_conf === '') {
        $message = "Tous les champs sont obligatoires.";
    } 
    
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse email invalide.";
    } 
   
    elseif ($mdp !== $mdp_conf) {
        $message = "Les mots de passe ne correspondent pas.";
    } 
  
    elseif (
        strlen($mdp) < 8 ||
        !preg_match('/[A-Z]/', $mdp) ||
        !preg_match('/[a-z]/', $mdp) ||
        !preg_match('/[0-9]/', $mdp) ||
        !preg_match('/[\W]/', $mdp)
    ) {
        $message = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
    } 
    else {
        
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = "Cet email est déjà utilisé.";
        } else {
          
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO utilisateurs (email, motdepasse) VALUES (?, ?)");
            $ins->execute([$email, $hash]);

            header("Location: index.php");
            exit;
        }
    }
}
?>

<h1 class="title">Page d'inscription</h1>

<?php if ($message): ?>
  <div class="notification is-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="inscription.php">
  <div class="field">
    <label class="label">Adresse mail:</label>
    <div class="control">
      <input class="input" type="email" name="email" placeholder="Saisir votre adresse email" required>
    </div>
  </div>

  <div class="field">
    <label class="label">Mot de passe:</label>
    <div class="control">
      <input class="input" type="password" name="motdepasse" required>
    </div>
    <label class="label">Mot de passe (Confirmation)</label>
    <div class="control">
      <input class="input" type="password" name="motdepasse_conf" required>
    </div>
  </div>

  <div class="field">
    <div class="control">
      <button class="button is-primary" type="submit">M'inscrire</button>
    </div>
  </div>
</form>

<?php require 'includes/footer.php'; ?>
