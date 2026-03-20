<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Attestations';

requireLogin();
$pdo = getDB();

// ── GENERATE ATTESTATION ───────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $fid = (int)($_POST['formation_id'] ?? 0);
    $pid = (int)($_POST['participant_id'] ?? 0);
    $note = $_POST['note'] ?? null;

    if ($fid && $pid) {
        // Vérifier que participant est bien inscrit et formation terminée
        $check = $pdo->prepare("SELECT a.id FROM affectations a JOIN formations f ON f.id=a.formation_id WHERE a.formation_id=? AND a.participant_id=? AND a.statut='Confirmée'");
        $check->execute([$fid,$pid]);
        if ($check->fetch()) {
            $year = date('Y');
            $count = $pdo->query("SELECT COUNT(*)+1 FROM attestations WHERE YEAR(date_emission)=$year")->fetchColumn();
            $numero = sprintf('SON/ATT/%s/%03d', $year, $count);
            try {
                $stmt = $pdo->prepare("INSERT INTO attestations (numero, formation_id, participant_id, note_finale) VALUES (?,?,?,?)");
                $stmt->execute([$numero, $fid, $pid, $note ?: null]);
                setFlash('success', "Attestation $numero générée.");
            } catch (PDOException $e) {
                setFlash('error', 'Une attestation existe déjà pour ce participant et cette formation.');
            }
        } else {
            setFlash('error', 'Le participant n\'est pas inscrit ou confirmé dans cette formation.');
        }
    }
    header('Location: attestations.php'); exit;
}

// ── PRINT VIEW ─────────────────────────────────────────
if (isset($_GET['print'])) {
    $att = $pdo->prepare("
        SELECT at.*, f.titre, f.domaine, f.duree_heures, f.lieu, f.date_debut, f.date_fin,
               CONCAT(p.genre,' ',p.nom,' ',p.prenom) AS participant_nom,
               p.matricule, p.poste, p.direction
        FROM attestations at
        JOIN formations f  ON f.id  = at.formation_id
        JOIN participants p ON p.id = at.participant_id
        WHERE at.id = ?
    ");
    $att->execute([(int)$_GET['print']]);
    $att = $att->fetch();
    if ($att) { include __DIR__ . '/../includes/print_attestation.php'; exit; }
}

// ── FETCH ─────────────────────────────────────────────
$attestations = $pdo->query("
    SELECT at.*, f.titre AS formation_titre, f.code,
           CONCAT(p.genre,' ',p.nom,' ',p.prenom) AS participant_nom,
           p.matricule
    FROM attestations at
    JOIN formations f  ON f.id  = at.formation_id
    JOIN participants p ON p.id = at.participant_id
    ORDER BY at.date_emission DESC
")->fetchAll();

$formations   = $pdo->query("SELECT id, code, titre FROM formations WHERE statut IN ('En cours','Terminée') ORDER BY titre")->fetchAll();
$participants = $pdo->query("SELECT id, matricule, CONCAT(genre,' ',nom,' ',prenom) AS nom_complet FROM participants ORDER BY nom")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<!-- GENERATOR -->
<?php if (isAdmin()): ?>
<div class="card" style="margin-bottom:1.2rem">
  <div class="card-header"><h3>Générer une attestation</h3></div>
  <form method="POST" style="padding:1.4rem">
    <div class="form-row" style="grid-template-columns:1fr 1fr 1fr auto;align-items:end">
      <div class="form-group" style="margin:0">
        <label>Participant *</label>
        <select name="participant_id" class="form-select" required>
          <option value="">— Sélectionner —</option>
          <?php foreach ($participants as $p): ?>
          <option value="<?= $p['id'] ?>"><?= e($p['nom_complet']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin:0">
        <label>Formation *</label>
        <select name="formation_id" class="form-select" required>
          <option value="">— Sélectionner —</option>
          <?php foreach ($formations as $f): ?>
          <option value="<?= $f['id'] ?>">[<?= e($f['code']) ?>] <?= e($f['titre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin:0">
        <label>Note /20</label>
        <input type="number" name="note" step="0.5" min="0" max="20" placeholder="Ex: 16">
      </div>
      <button type="submit" class="btn-primary" style="margin-top:1.5rem">📄 Générer</button>
    </div>
  </form>
</div>
<?php endif; ?>

<!-- TABLE -->
<div class="card">
  <div class="card-header">
    <h3>Attestations émises</h3>
    <span style="font-size:.82rem;color:var(--text-muted)"><?= count($attestations) ?> attestation(s)</span>
  </div>
  <table class="data-table">
    <thead>
      <tr><th>Numéro</th><th>Participant</th><th>Matricule</th><th>Formation</th><th>Date émission</th><th>Note</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($attestations)): ?>
      <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:var(--text-muted)">Aucune attestation émise.</td></tr>
      <?php endif; ?>
      <?php foreach ($attestations as $a): ?>
      <tr>
        <td><code style="font-size:.78rem;color:var(--orange)"><?= e($a['numero']) ?></code></td>
        <td style="font-weight:500"><?= e($a['participant_nom']) ?></td>
        <td><code style="font-size:.78rem;color:var(--text-muted)"><?= e($a['matricule']) ?></code></td>
        <td style="font-size:.84rem"><?= e(mb_strimwidth($a['formation_titre'], 0, 50, '…')) ?></td>
        <td style="font-size:.82rem;color:var(--text-muted)"><?= date('d/m/Y', strtotime($a['date_emission'])) ?></td>
        <td>
          <?php if ($a['note_finale']): ?>
          <span class="badge-status <?= $a['note_finale']>=10?'badge-active':'badge-cancelled' ?>">
            <?= number_format($a['note_finale'],1) ?>/20
          </span>
          <?php else: ?>
          <span style="color:var(--text-muted)">—</span>
          <?php endif; ?>
        </td>
        <td>
          <a class="btn-icon" href="attestations.php?print=<?= $a['id'] ?>" target="_blank" title="Imprimer">🖨</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
