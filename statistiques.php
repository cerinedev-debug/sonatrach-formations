<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Statistiques';

requireLogin();
$pdo = getDB();

$stats = [
    'total_formations'   => $pdo->query("SELECT COUNT(*) FROM formations")->fetchColumn(),
    'en_cours'           => $pdo->query("SELECT COUNT(*) FROM formations WHERE statut='En cours'")->fetchColumn(),
    'terminees'          => $pdo->query("SELECT COUNT(*) FROM formations WHERE statut='Terminée'")->fetchColumn(),
    'total_participants' => $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn(),
    'total_affectations' => $pdo->query("SELECT COUNT(*) FROM affectations WHERE statut='Confirmée'")->fetchColumn(),
    'total_attestations' => $pdo->query("SELECT COUNT(*) FROM attestations")->fetchColumn(),
    'heures_total'       => $pdo->query("SELECT SUM(duree_heures) FROM formations")->fetchColumn() ?? 0,
];

$parDomaine = $pdo->query("SELECT domaine, COUNT(*) as n FROM formations GROUP BY domaine")->fetchAll();
$parStatut  = $pdo->query("SELECT statut, COUNT(*) as n FROM formations GROUP BY statut")->fetchAll();
$topFormations = $pdo->query("
    SELECT f.titre, COUNT(a.id) as inscrits
    FROM formations f LEFT JOIN affectations a ON a.formation_id=f.id AND a.statut='Confirmée'
    GROUP BY f.id ORDER BY inscrits DESC LIMIT 5
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="stats-grid">
  <div class="stat-card" style="--accent:#F97316;--accent-bg:rgba(249,115,22,0.1)">
    <div class="stat-top"><div class="stat-icon-box">📚</div></div>
    <div class="stat-num"><?= $stats['total_formations'] ?></div>
    <div class="stat-label">Total formations</div>
    <div class="stat-trend"><?= $stats['en_cours'] ?> en cours</div>
  </div>
  <div class="stat-card" style="--accent:#3B82F6;--accent-bg:rgba(59,130,246,0.1)">
    <div class="stat-top"><div class="stat-icon-box">👥</div></div>
    <div class="stat-num"><?= $stats['total_participants'] ?></div>
    <div class="stat-label">Participants</div>
    <div class="stat-trend"><?= $stats['total_affectations'] ?> inscriptions confirmées</div>
  </div>
  <div class="stat-card" style="--accent:#22C55E;--accent-bg:rgba(34,197,94,0.1)">
    <div class="stat-top"><div class="stat-icon-box">⏱️</div></div>
    <div class="stat-num"><?= number_format($stats['heures_total']) ?></div>
    <div class="stat-label">Heures de formation</div>
    <div class="stat-trend"><?= $stats['terminees'] ?> terminées</div>
  </div>
  <div class="stat-card" style="--accent:#A855F7;--accent-bg:rgba(168,85,247,0.1)">
    <div class="stat-top"><div class="stat-icon-box">📄</div></div>
    <div class="stat-num"><?= $stats['total_attestations'] ?></div>
    <div class="stat-label">Attestations émises</div>
    <div class="stat-trend">Total cumulé</div>
  </div>
</div>

<div class="dashboard-grid">

  <div class="card">
    <div class="card-header"><h3>Formations par domaine</h3></div>
    <?php
    $colors = ['HSE'=>'#F97316','Informatique'=>'#3B82F6','Management'=>'#E8A020','Technique'=>'#22C55E','Langue'=>'#A855F7','Autre'=>'#6B7280'];
    $max = max(array_column($parDomaine,'n') ?: [1]);
    foreach ($parDomaine as $d):
      $col = $colors[$d['domaine']] ?? '#F97316';
      $pct = round($d['n']/$max*100);
    ?>
    <div class="progress-item">
      <div class="progress-label">
        <span><?= e($d['domaine']) ?></span>
        <span><?= $d['n'] ?> formation<?= $d['n']>1?'s':'' ?></span>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $pct ?>%;background:<?= $col ?>"></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="card">
    <div class="card-header"><h3>Top 5 formations les plus suivies</h3></div>
    <table class="mini-table">
      <thead><tr><th>Formation</th><th style="text-align:center">Inscrits</th></tr></thead>
      <tbody>
        <?php foreach ($topFormations as $t): ?>
        <tr>
          <td style="font-size:.83rem"><?= e(mb_strimwidth($t['titre'],0,45,'…')) ?></td>
          <td style="text-align:center">
            <span class="badge-status badge-active"><?= $t['inscrits'] ?></span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card full-width">
    <div class="card-header"><h3>Répartition par statut</h3></div>
    <div style="display:flex;gap:1.5rem;padding:1.5rem;flex-wrap:wrap">
      <?php
      $sColors = ['En cours'=>'#F97316','Terminée'=>'#22C55E','Planifiée'=>'#3B82F6','Annulée'=>'#EF4444'];
      foreach ($parStatut as $s):
        $col = $sColors[$s['statut']] ?? '#888';
      ?>
      <div style="flex:1;min-width:140px;background:var(--surface2);border:1px solid var(--border);border-radius:10px;padding:1.2rem;text-align:center;border-top:3px solid <?= $col ?>">
        <div style="font-family:'Roboto Condensed',sans-serif;font-size:2rem;font-weight:700;color:<?= $col ?>"><?= $s['n'] ?></div>
        <div style="font-size:.8rem;color:var(--text-muted);margin-top:.3rem"><?= e($s['statut']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
