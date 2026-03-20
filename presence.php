<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Feuille de Présence';

requireRole('admin','formateur');
$pdo = getDB();

// ── SAVE PRESENCE ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fid    = (int)($_POST['formation_id'] ?? 0);
    $date   = $_POST['date_seance'] ?? date('Y-m-d');
    $statuts = $_POST['presence'] ?? [];

    foreach ($statuts as $pid => $statut) {
        $stmt = $pdo->prepare("
            INSERT INTO presences (formation_id, participant_id, date_seance, statut)
            VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE statut=VALUES(statut)
        ");
        $stmt->execute([$fid, (int)$pid, $date, $statut]);
    }
    setFlash('success', 'Présences enregistrées pour le ' . date('d/m/Y', strtotime($date)));
    header("Location: presence.php?formation_id=$fid&date=$date"); exit;
}

$fid  = (int)($_GET['formation_id'] ?? 0);
$date = $_GET['date'] ?? date('Y-m-d');

$formations = $pdo->query("SELECT id, code, titre FROM formations WHERE statut != 'Annulée' ORDER BY titre")->fetchAll();

$inscrits  = [];
$presences = [];

if ($fid) {
    $inscrits = $pdo->prepare("
        SELECT p.*, a.statut AS aff_statut
        FROM participants p
        JOIN affectations a ON a.participant_id = p.id
        WHERE a.formation_id = ? AND a.statut = 'Confirmée'
        ORDER BY p.nom, p.prenom
    ");
    $inscrits->execute([$fid]);
    $inscrits = $inscrits->fetchAll();

    $presRows = $pdo->prepare("SELECT participant_id, statut FROM presences WHERE formation_id=? AND date_seance=?");
    $presRows->execute([$fid, $date]);
    foreach ($presRows->fetchAll() as $r) {
        $presences[$r['participant_id']] = $r['statut'];
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!-- FILTER -->
<div class="card" style="margin-bottom:1.2rem">
  <form method="GET" style="padding:1.2rem">
    <div class="form-row" style="grid-template-columns:1fr 1fr auto;align-items:end">
      <div class="form-group" style="margin:0">
        <label>Formation</label>
        <select name="formation_id" class="form-select">
          <option value="">— Sélectionner —</option>
          <?php foreach ($formations as $f): ?>
          <option value="<?= $f['id'] ?>" <?= $f['id']==$fid?'selected':'' ?>>[<?= e($f['code']) ?>] <?= e($f['titre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin:0">
        <label>Date de séance</label>
        <input type="date" name="date" value="<?= e($date) ?>">
      </div>
      <button type="submit" class="btn-primary" style="margin-top:1.5rem">Charger</button>
    </div>
  </form>
</div>

<?php if ($fid && !empty($inscrits)): ?>
<div class="card">
  <div class="card-header">
    <h3>Présence — <?= date('d/m/Y', strtotime($date)) ?></h3>
    <span style="font-size:.82rem;color:var(--text-muted)"><?= count($inscrits) ?> participants</span>
  </div>
  <form method="POST">
    <input type="hidden" name="formation_id" value="<?= $fid ?>">
    <input type="hidden" name="date_seance"  value="<?= e($date) ?>">

    <div class="presence-grid">
      <?php foreach ($inscrits as $p):
        $cur = $presences[$p['id']] ?? 'Présent';
      ?>
      <div class="presence-card">
        <div>
          <div style="font-weight:500;font-size:.88rem"><?= e($p['genre'].' '.$p['nom'].' '.$p['prenom']) ?></div>
          <div style="font-size:.74rem;color:var(--text-muted)"><?= e($p['matricule']) ?> · <?= e($p['poste']) ?></div>
        </div>
        <div class="presence-toggle">
          <?php foreach (['Présent','Absent','Retard'] as $s):
            $icons = ['Présent'=>'✓','Absent'=>'✗','Retard'=>'⏱'];
            $active = $cur===$s ? 'pres-btn '.strtolower($s==='Présent'?'present':($s==='Absent'?'absent':'retard')) : 'pres-btn';
          ?>
          <label style="cursor:pointer">
            <input type="radio" name="presence[<?= $p['id'] ?>]" value="<?= $s ?>"
                   <?= $cur===$s?'checked':'' ?> style="display:none"
                   onchange="this.closest('.presence-toggle').querySelectorAll('.pres-btn').forEach(b=>b.className='pres-btn');this.nextElementSibling.className='pres-btn <?= $s==='Présent'?'present':($s==='Absent'?'absent':'retard') ?>'">
            <span class="pres-btn <?= $cur===$s?($s==='Présent'?'present':($s==='Absent'?'absent':'retard')):'' ?>"><?= $icons[$s] ?></span>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div style="padding:1.2rem;border-top:1px solid var(--border);display:flex;justify-content:flex-end">
      <button type="submit" class="btn-primary">💾 Enregistrer la présence</button>
    </div>
  </form>
</div>

<?php elseif ($fid): ?>
<div class="card">
  <div class="empty-state">Aucun participant confirmé pour cette formation.</div>
</div>
<?php else: ?>
<div class="card">
  <div class="empty-state">Sélectionnez une formation pour charger la feuille de présence.</div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
