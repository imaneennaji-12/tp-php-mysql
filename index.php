<?php
session_start();

$erreur = "";
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $saisie  = trim($_POST['captcha'] ?? '');

    // On récupère puis on supprime le code : il ne sert qu'une fois
    $attendu = $_SESSION['captcha'] ?? '';
    unset($_SESSION['captcha']);

    if ($nom === '' || $message === '') {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif ($attendu === '' || !hash_equals($attendu, $saisie)) {
        $erreur = "Code de vérification incorrect. Un nouveau code a été généré.";
    } else {
        $succes = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Formulaire avec CAPTCHA</title></head>
<body>
  <h1>Contact</h1>

  <?php if ($succes): ?>
    <p style="color:green">Message envoyé avec succès, merci
       <?= htmlspecialchars($nom) ?> !</p>
    <p><a href="index.php">Nouveau message</a></p>
  <?php else: ?>

    <?php if ($erreur): ?>
      <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
      <p><input name="nom" placeholder="Nom"
         value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"></p>
      <p><textarea name="message" placeholder="Message"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></p>

      <p>
        <img id="captcha-img" src="captcha.php?t=<?= time() ?>" alt="CAPTCHA">
        <button type="button"
          onclick="document.getElementById('captcha-img').src='captcha.php?t='+Date.now()">
          ↻ Nouveau code
        </button>
      </p>
      <p><input name="captcha" placeholder="Recopiez le code" autocomplete="off"></p>
      <button>Envoyer</button>
    </form>

  <?php endif; ?>
</body>
</html>