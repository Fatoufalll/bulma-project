<?php
require 'includes/db.php';

if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit;
}

require 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau = $_POST['nouveau'] ?? '';
    $nouveau_conf = $_POST['nouveau_conf'] ?? '';

   
    if ($nouveau === '' || $nouveau_conf === '') {
        $message = "Tous les champs sont obligatoires.";
    }

    elseif ($nouveau !== $nouveau_conf) {
        $message = "Les mots de passe ne correspondent pas.";
    }
  
    elseif (
        strlen($nouveau) < 8 ||
        !preg_match('/[A-Z]/', $nouveau) ||
        !preg_match('/[a-z]/', $nouveau) ||
        !preg_match('/[0-9]/', $nouveau) ||
        !preg_match('/[\W]/', $nouveau)
    ) {
        $message = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
    }
   
    else {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE utilisateurs SET motdepasse = ? WHERE id = ?");
        $stmt->execute([$hash, $_SESSION['id']]);

        header("Location: index.php");
        exit;
    }
}
?>

<strong><?= htmlspecialchars($_SESSION['email']) ?></strong>
<p>Vous êtes bien connecté!!!</p>
<h1 class="title">Modification du mot de passe</h1>

<?php if ($message): ?>
  <div class="notification is-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="modif_mdp.php">
  <div class="field">
    <label class="label">Nouveau mot de passe :</label>
    <div class="control">
      <input class="input" type="password" name="nouveau" required>
    </div>

    <label class="label">Confirmation du nouveau mot de passe :</label>
    <div class="control">
      <input class="input" type="password" name="nouveau_conf" required>
    </div>
  </div>

  <div class="field">
    <div class="control">
      <button class="button is-primary" type="submit">Modifier</button>
    </div>
  </div>
</form>

<?php require 'includes/footer.php'; ?>
