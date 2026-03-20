<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Affectations';

requireRole('admin');
$pdo = getDB();

// ── DELETE ────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM affectations WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success', 'Affectation supprimée.');
    header('Location: affectations.php'); exit;
}

// ── CONFIRM ───────────────────────────────────────────
if (isset($_GET['confirm'])) {
    $pdo->prepare("UPDATE affectations SET statut='Confirmée' WHERE id=?")->execute([(int)$_GET['confirm']]);
    setFlash('success', 'Affectation confirmée.');
    header('Location: affectations.php'); exit;
}

// ── ADD ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fid = (int)($_POST['formation_id'] ?? 0);
    $pid = (int)($_POST['participant_id'] ?? 0);
    if ($fid && $pid) {
        try {
            $pdo->prepare("INSERT INTO affectations (formation_id,participant_id) VALUES (?,?)")->execute([$fid,$pid]);
            setFlash('success', 'Participant affecté à la formation.');
        } catch (PDOException $e) {
            setFlash('error', 'Cette affectation existe déjà.');
        }
    }
    header('Location: affectations.php'); exit;
}

// ── FETCH ─────────────────────────────────────────────
$affectations = $pdo->query("
    SELECT a.*,
           CONCAT(p.genre,' ',p.nom,' ',p.prenom) AS participant_nom, p.matricule, p.poste,
           f.titre AS formation_titre, f.code AS formation_code
    FROM affectations a
    JOIN participants p ON p.id = a.participant_id
    JOIN formations  f ON f.id = a.formation_id
    ORDER BY a.created_at DESC
")->fetchAll();

$formations   = $pdo->query("SELECT id, code, titre FROM formations WHERE statut != 'Annulée' ORDER BY titre")->fetchAll();
$participants = $pdo->query("SELECT id, matricule, CONCAT(genre,' ',nom,' ',prenom) AS nom_complet FROM participants ORDER BY nom")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<!-- FORM AFFECTATION -->
<div class="card" style="margin-bottom:1.2rem">
  <div class="card-header"><h3>Affecter un participant</h3></div>
  <form method="POST" style="padding:1.4rem">
    <div class="form-row" style="grid-template-columns:1fr 1fr auto;align-items:end">
      <div class="form-group" style="margin:0">
        <label>Formation *</label>
        <select name="formation_id" class="form-select" required>
          <option value="">— Choisir une formation —</option>
          <?php foreach ($formations as $f): ?>
          <option value="<?= $f['id'] ?>">[<?= e($f['code']) ?>] <?= e($f['titre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin:0">
        <label>Participant *</label>
        <select name="participant_id" class="form-select" required>
          <option value="">— Choisir un participant —</option>
          <?php foreach ($participants as $p): ?>
          <option value="<?= $p['id'] ?>"><?= e($p['nom_complet']) ?> (<?= e($p['matricule']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn-primary" style="margin-top:1.5rem">+ Affecter</button>
    </div>
  </form>
</div>

<!-- TABLE -->
<div class="card">
  <div class="card-header">
    <h3>Liste des affectations</h3>
    <span style="font-size:.82rem;color:var(--text-muted)"><?= count($affectations) ?> affectation(s)</span>
  </div>
  <table class="data-table">
    <thead>
      <tr><th>Participant</th><th>Matricule</th><th>Formation</th><th>Date</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($affectations)): ?>
      <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--text-muted)">Aucune affectation.</td></tr>
      <?php endif; ?>
      <?php foreach ($affectations as $a):
        $cls = $a['statut']==='Confirmée' ? 'badge-active' : ($a['statut']==='Annulée' ? 'badge-cancelled' : 'badge-pending');
      ?>
      <tr>
        <td style="font-weight:500"><?= e($a['participant_nom']) ?></td>
        <td><code style="font-size:.78rem;color:var(--text-muted)"><?= e($a['matricule']) ?></code></td>
        <td>
          <div style="font-size:.84rem"><?= e($a['formation_titre']) ?></div>
          <div style="font-size:.75rem;color:var(--text-muted)"><?= e($a['formation_code']) ?></div>
        </td>
        <td style="font-size:.82rem;color:var(--text-muted)"><?= date('d/m/Y', strtotime($a['date_affectation'])) ?></td>
        <td><span class="badge-status <?= $cls ?>"><?= e($a['statut']) ?></span></td>
        <td>
          <div style="display:flex;gap:.3rem">
            <?php if ($a['statut'] === 'En attente'): ?>
            <a class="btn-icon" href="affectations.php?confirm=<?= $a['id'] ?>" style="color:#22C55E" title="Confirmer">✓</a>
            <?php endif; ?>
            <a class="btn-icon" href="affectations.php?delete=<?= $a['id'] ?>"
               onclick="return confirm('Supprimer ?')" style="color:#EF4444">✕</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
