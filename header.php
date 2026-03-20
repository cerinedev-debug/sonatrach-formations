<?php
// includes/header.php
// Nécessite que $pageTitle soit défini avant inclusion
requireLogin();
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Dashboard') ?> — SONATRACH Formations</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto+Condensed:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/sonatrach-formations/assets/css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <svg width="30" height="30" viewBox="0 0 48 48" fill="none">
      <path d="M24 4L44 38H4L24 4Z" fill="#F97316" opacity="0.9"/>
      <path d="M24 14L38 38H10L24 14Z" fill="white" opacity="0.15"/>
      <circle cx="24" cy="28" r="5" fill="white"/>
    </svg>
    <span>SONATRACH</span>
  </div>

  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_nom'], 0, 1)) ?></div>
    <div>
      <div class="user-name"><?= e($_SESSION['user_nom']) ?></div>
      <div class="user-role"><?= ucfirst(e($_SESSION['user_role'])) ?></div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section">TABLEAU DE BORD</div>
    <a class="nav-item <?= $currentPage==='dashboard'?'active':'' ?>" href="/sonatrach-formations/dashboard.php">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <?php if (isAdmin()): ?>
    <div class="nav-section">FORMATIONS</div>
    <a class="nav-item <?= $currentPage==='formations'?'active':'' ?>" href="/sonatrach-formations/pages/formations.php">
      <span class="nav-icon">📚</span> Formations
    </a>
    <a class="nav-item <?= $currentPage==='participants'?'active':'' ?>" href="/sonatrach-formations/pages/participants.php">
      <span class="nav-icon">👥</span> Participants
    </a>
    <a class="nav-item <?= $currentPage==='affectations'?'active':'' ?>" href="/sonatrach-formations/pages/affectations.php">
      <span class="nav-icon">🔗</span> Affectations
    </a>
    <a class="nav-item <?= $currentPage==='presence'?'active':'' ?>" href="/sonatrach-formations/pages/presence.php">
      <span class="nav-icon">✅</span> Présence
    </a>
    <?php endif; ?>

    <?php if (isFormateur()): ?>
    <div class="nav-section">MES FORMATIONS</div>
    <a class="nav-item <?= $currentPage==='mes_formations'?'active':'' ?>" href="/sonatrach-formations/pages/mes_formations.php">
      <span class="nav-icon">📚</span> Mes Formations
    </a>
    <a class="nav-item <?= $currentPage==='evaluations'?'active':'' ?>" href="/sonatrach-formations/pages/evaluations.php">
      <span class="nav-icon">📝</span> Évaluations
    </a>
    <?php endif; ?>

    <?php if (isParticipant()): ?>
    <div class="nav-section">MON ESPACE</div>
    <a class="nav-item <?= $currentPage==='mon_planning'?'active':'' ?>" href="/sonatrach-formations/pages/mon_planning.php">
      <span class="nav-icon">📅</span> Mon Planning
    </a>
    <a class="nav-item <?= $currentPage==='mes_resultats'?'active':'' ?>" href="/sonatrach-formations/pages/mes_resultats.php">
      <span class="nav-icon">🎓</span> Mes Résultats
    </a>
    <?php endif; ?>

    <div class="nav-section">RAPPORTS</div>
    <a class="nav-item <?= $currentPage==='statistiques'?'active':'' ?>" href="/sonatrach-formations/pages/statistiques.php">
      <span class="nav-icon">📈</span> Statistiques
    </a>
    <a class="nav-item <?= $currentPage==='attestations'?'active':'' ?>" href="/sonatrach-formations/pages/attestations.php">
      <span class="nav-icon">📄</span> Attestations
    </a>
  </nav>

  <a class="btn-logout" href="/sonatrach-formations/logout.php">🚪 Déconnexion</a>
</aside>

<!-- MAIN -->
<div class="main-content">

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="topbar-left">
      <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
      <div>
        <h2 class="page-title"><?= e($pageTitle ?? 'Dashboard') ?></h2>
        <p class="page-breadcrumb">Accueil → <span><?= e($pageTitle ?? 'Dashboard') ?></span></p>
      </div>
    </div>
    <div class="topbar-right">
      <div class="notif-badge">🔔 <span class="badge">3</span></div>
      <div class="topbar-date"><?= date('d M Y') ?></div>
    </div>
  </header>

  <!-- FLASH MESSAGE -->
  <?php if ($flash): ?>
  <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <!-- PAGE CONTENT -->
  <div class="page-body">
