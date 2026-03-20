<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

startSession();

// Déjà connecté → dashboard
if (isLoggedIn()) {
    header('Location: /sonatrach-formations/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (!login($email, $password)) {
        $error = 'Email ou mot de passe incorrect.';
    } else {
        header('Location: /sonatrach-formations/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — SONATRACH Formations</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto+Condensed:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/sonatrach-formations/assets/css/style.css">
</head>
<body>

<div class="login-page">

  <!-- GAUCHE -->
  <div class="login-left">
    <div class="login-left-logo">
      <svg width="44" height="44" viewBox="0 0 48 48" fill="none">
        <path d="M24 4L44 38H4L24 4Z" fill="#F97316" opacity="0.9"/>
        <path d="M24 14L38 38H10L24 14Z" fill="white" opacity="0.15"/>
        <circle cx="24" cy="28" r="5" fill="white"/>
      </svg>
      <span>SONATRACH</span>
    </div>

    <div class="login-left-content">
      <h1>Système de <span>Gestion</span><br>des Formations</h1>
      <p>Gérez, planifiez et suivez toutes vos formations internes en un seul endroit. Accessible aux RH, formateurs et participants.</p>
    </div>

    <div class="login-left-stats">
      <div class="ls-stat">
        <div class="ls-num">+1200</div>
        <div class="ls-label">Employés formés</div>
      </div>
      <div class="ls-stat">
        <div class="ls-num">87</div>
        <div class="ls-label">Formations / an</div>
      </div>
      <div class="ls-stat">
        <div class="ls-num">91%</div>
        <div class="ls-label">Taux présence</div>
      </div>
    </div>
  </div>

  <!-- DROITE -->
  <div class="login-right">
    <div class="login-form-wrap">
      <h2>Connexion</h2>
      <p>Accédez à votre espace de formation</p>

      <?php if ($error): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="email@sonatrach.dz" required autofocus>
        </div>
        <div class="form-group">
          <label>Mot de passe</label>
          <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">Se connecter →</button>
      </form>

      <div class="login-hint">
        <strong>Comptes de test :</strong><br>
        admin@sonatrach.dz &nbsp;|&nbsp;
        r.mebarki@sonatrach.dz &nbsp;|&nbsp;
        a.benali@sonatrach.dz<br>
        Mot de passe : <strong>password</strong>
      </div>
    </div>
  </div>

</div>

</body>
</html>
