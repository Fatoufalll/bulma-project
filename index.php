<?php 
require 'includes/db.php';
require 'includes/header.php';

$connected = isset($_SESSION['email']);
if(isset($_GET['logout'])) {
    session_destroy();
    echo "<script>
            if(confirm('Voulez-vous vraiment vous déconnecter ?')) {
                window.location.href='index.php';
            } else {
                window.location.href='index.php';
            }
          </script>";
}
?>

<h1 class="title">Bienvenue!</h1>

<?php if(!$connected): ?>
    <?php
    $stmt = $pdo->query("SELECT id, email FROM utilisateurs ORDER BY email ASC");
    $users = $stmt->fetchAll();
    if (!$users) {
        echo "<p>Aucun utilisateur inscrit.</p>";
    } else {
        echo "<div class='list'>";
        foreach ($users as $u) {
            $email = htmlspecialchars($u['email']);
            echo "<span class='list-item'>$email</span>"; 
        }
        echo "</div>";
    }
    ?>

<?php else: ?>

    <?php
    $stmt = $pdo->query("SELECT id, email FROM utilisateurs ORDER BY email ASC");
    $users = $stmt->fetchAll();
    if (!$users) {
        echo "<p>Aucun utilisateur enregistré.</p>";
    } else {
        echo "<div class='list'>";
        foreach ($users as $u) {
            $email = htmlspecialchars($u['email']);
            echo "<a class='list-item' href='publications.php?email=" . urlencode($u['email']) . "'>$email</a>";
        }
        echo "</div>";
    }
    ?>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
