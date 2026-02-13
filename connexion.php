<?php
require 'includes/db.php';
require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['motdepasse'] ?? '';

    if ($email === '' || $mdp === '') {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("SELECT id, motdepasse FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['motdepasse'])) {
            
            $_SESSION['id'] = $user['id'];
            $_SESSION['email'] = $email;
            header("Location: modif_mdp.php");
            exit;
        } else {
            $message = "Identifiants invalides.";
        }
    }
}
?>

<h1 class="title">Page de connexion</h1>

<?php if ($message): ?>
  <div class="notification is-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="connexion.php">
  <div class="field">
    <label class="label">Adresse mail :</label>
    <div class="control">
      <input class="input" type="email" name="email" required>
    </div>
  </div>

  <div class="field">
    <label class="label">Mot de passe :</label>
    <div class="control">
      <input class="input" type="password" name="motdepasse" required>
    </div>
  </div>

  <div class="field">
    <div class="control">
      <button class="button is-primary" type="submit">Se connecter</button>
      
    </div>
  </div>
</form>

<?php require 'includes/footer.php'; ?>
