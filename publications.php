<?php
require 'includes/db.php';

if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit;
}

require 'includes/header.php';

$targetEmail = $_GET['email'] ?? $_SESSION['email'];

$stmt = $pdo->prepare("SELECT id, email FROM utilisateurs WHERE email = ?");
$stmt->execute([$targetEmail]);
$target = $stmt->fetch();
if (!$target) {
    echo "<div class='notification is-warning'>Utilisateur non trouvé.</div>";
    require 'includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $targetEmail === $_SESSION['email']) {
    $contenu = trim($_POST['contenu'] ?? '');
    if ($contenu !== '') {
        $ins = $pdo->prepare("INSERT INTO publications (utilisateur_id, contenu) VALUES (?, ?)");
        $ins->execute([$_SESSION['id'], $contenu]);
        
        header("Location: publications.php?email=" . urlencode($targetEmail));
        exit;
    }
}

$stm = $pdo->prepare("SELECT p.*, u.email FROM publications p JOIN utilisateurs u ON p.utilisateur_id = u.id WHERE u.id = ? ORDER BY p.date_publication DESC");
$stm->execute([$target['id']]);
$posts = $stm->fetchAll();
?>

<h1 class="title"><?= htmlspecialchars($target['email']) ?></h1>

<?php if ($targetEmail === $_SESSION['email']): ?>
  <form method="post" action="publications.php?email=<?= urlencode($targetEmail) ?>">
    <div class="field">
      <label class="label">Nouveau message</label>
      <div class="control">
        <textarea class="textarea" name="contenu" placeholder="Écris ton message..." required></textarea>
      </div>
    </div>
    <div class="field">
      <div class="control">
        <button class="button is-primary" type="submit">Publier</button>
      </div>
    </div>
  </form>
<?php endif; ?>

<div class="content">
  <?php if (!$posts): ?>
    <p>Aucune publication.</p>
  <?php else: ?>
    <h2 class="subtitle">Liste des publications</h2>
    <?php foreach ($posts as $p): ?>
      <article class="box">
        <p><strong></strong><small><?= $p['date_publication'] ?></small></p>
        <div><?= nl2br(htmlspecialchars($p['contenu'])) ?></div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
