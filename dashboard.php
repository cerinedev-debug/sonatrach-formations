<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Dashboard';

requireLogin();
$pdo = getDB();

// Stats
$totalFormations  = $pdo->query("SELECT COUNT(*) FROM formations")->fetchColumn();
$formationsActives = $pdo->query("SELECT COUNT(*) FROM formations WHERE statut='En cours'")->fetchColumn();
$totalParticipants = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
$totalTerminees    = $pdo->query("SELECT COUNT(*) FROM formations WHERE statut='Terminée'")->fetchColumn();
$totalAttestations = $pdo->query("SELECT COUNT(*) FROM attestations")->fetchColumn();

// Formations récentes
$recentFormations = $pdo->query("
    SELECT f.*, 
           CONCAT(u.nom,' ',u.prenom) AS formateur_nom,
           (SELECT COUNT(*) FROM affectations a WHERE a.formation_id = f.id) AS nb_inscrits
    FROM formations f
    LEFT JOIN utilisateurs u ON u.id = f.formateur_id
    ORDER BY f.created_at DESC LIMIT 6
")->fetchAll();

// Stats par domaine
$domaineStats = $pdo->query("
    SELECT domaine, COUNT(*) as total FROM formations GROUP BY domaine ORDER BY total DESC
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="stats-grid">
  <div class="stat-card" style="--accent:#F97316;--accent-bg:rgba(249,115,22,0.12)">
    <div class="stat-top">
      <div class="stat-icon-box">📚</div>
    </div>
    <div class="stat-num"><?= $formationsActives ?></div>
    <div class="stat-label">Formations en cours</div>
    <div class="stat-trend"><?= $totalFormations ?> au total</div>
  </div>
  <div class="stat-card" style="--accent:#3B82F6;--accent-bg:rgba(59,130,246,0.1)">
    <div class="stat-top">
      <div class="stat-icon-box">👥</div>
    </div>
    <div class="stat-num"><?= $totalParticipants ?></div>
    <div class="stat-label">Participants inscrits</div>
    <div class="stat-trend">Base employés active</div>
  </div>
  <div class="stat-card" style="--accent:#22C55E;--accent-bg:rgba(34,197,94,0.1)">
    <div class="stat-top">
      <div class="stat-icon-box">✅</div>
    </div>
    <div class="stat-num"><?= $totalTerminees ?></div>
    <div class="stat-label">Formations terminées</div>
    <div class="stat-trend">Cette année</div>
  </div>
  <div class="stat-card" style="--accent:#A855F7;--accent-bg:rgba(168,85,247,0.1)">
    <div class="stat-top">
      <div class="stat-icon-box">📄</div>
    </div>
    <div class="stat-num"><?= $totalAttestations ?></div>
    <div class="stat-label">Attestations émises</div>
    <div class="stat-trend">Total cumulé</div>
  </div>
</div>

<div class="dashboard-grid">

  <!-- Formations récentes -->
  <div class="card">
    <div class="card-header">
      <h3>Formations récentes</h3>
      <?php if(isAdmin()): ?>
      <a href="/sonatrach-formations/pages/formations.php" class="btn-sm">Voir tout →</a>
      <?php endif; ?>
    </div>
    <table class="mini-table">
      <thead>
        <tr><th>Titre</th><th>Domaine</th><th>Inscrits</th><th>Statut</th></tr>
      </thead>
      <tbody>
        <?php foreach ($recentFormations as $f): ?>
        <tr>
          <td>
            <div style="font-weight:500;font-size:.84rem"><?= e($f['titre']) ?></div>
            <div style="font-size:.75rem;color:var(--text-muted)"><?= e($f['lieu']) ?></div>
          </td>
          <td><span class="domaine-badge"><?= e($f['domaine']) ?></span></td>
          <td style="text-align:center"><?= $f['nb_inscrits'] ?>/<?= $f['places_max'] ?></td>
          <td><?php
            $cls = ['En cours'=>'badge-active','Terminée'=>'badge-completed','Planifiée'=>'badge-pending','Annulée'=>'badge-cancelled'];
            $c = $cls[$f['statut']] ?? 'badge-pending';
            echo '<span class="badge-status '.$c.'">'.e($f['statut']).'</span>';
          ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Répartition par domaine -->
  <div class="card">
    <div class="card-header"><h3>Répartition par domaine</h3></div>
    <?php
    $colors = ['HSE'=>'#F97316','Informatique'=>'#3B82F6','Management'=>'#E8A020','Technique'=>'#22C55E','Langue'=>'#A855F7','Autre'=>'#6B7280'];
    $maxVal  = max(array_column($domaineStats,'total') ?: [1]);
    foreach ($domaineStats as $d):
        $pct = round($d['total'] / $maxVal * 100);
        $col = $colors[$d['domaine']] ?? '#F97316';
    ?>
    <div class="progress-item">
      <div class="progress-label">
        <span><?= e($d['domaine']) ?></span>
        <span><?= $d['total'] ?> formation<?= $d['total']>1?'s':'' ?></span>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $pct ?>%;background:<?= $col ?>"></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
