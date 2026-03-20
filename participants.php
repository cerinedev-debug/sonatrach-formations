<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Participants';

requireRole('admin');
$pdo = getDB();

// ── DELETE ──────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM participants WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success', 'Participant supprimé.');
    header('Location: participants.php'); exit;
}

// ── ADD / EDIT ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)($_POST['id'] ?? 0);
    $mat       = trim($_POST['matricule'] ?? '');
    $nom       = strtoupper(trim($_POST['nom'] ?? ''));
    $prenom    = trim($_POST['prenom'] ?? '');
    $genre     = $_POST['genre'] ?? 'M.';
    $email     = trim($_POST['email'] ?? '');
    $tel       = trim($_POST['telephone'] ?? '');
    $poste     = trim($_POST['poste'] ?? '');
    $direction = trim($_POST['direction'] ?? '');

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE participants SET matricule=?,nom=?,prenom=?,genre=?,email=?,telephone=?,poste=?,direction=? WHERE id=?");
        $stmt->execute([$mat,$nom,$prenom,$genre,$email,$tel,$poste,$direction,$id]);
        setFlash('success', 'Participant modifié.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO participants (matricule,nom,prenom,genre,email,telephone,poste,direction) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$mat,$nom,$prenom,$genre,$email,$tel,$poste,$direction]);
        setFlash('success', 'Participant ajouté.');
    }
    header('Location: participants.php'); exit;
}

// ── FETCH ────────────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
$sql    = "SELECT p.*, (SELECT COUNT(*) FROM affectations a WHERE a.participant_id=p.id) AS nb_formations
           FROM participants p WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (p.nom LIKE ? OR p.prenom LIKE ? OR p.matricule LIKE ? OR p.poste LIKE ?)";
    $params = array_fill(0, 4, "%$search%");
}
$sql .= " ORDER BY p.nom, p.prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$participants = $stmt->fetchAll();

$editP = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM participants WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $editP = $s->fetch();
}

include __DIR__ . '/../includes/header.php';
?>

<div class="section-toolbar">
  <form method="GET" style="display:flex;gap:.6rem;flex:1">
    <input type="text" name="q" value="<?= e($search) ?>" placeholder="🔍  Nom, matricule, poste..." class="search-input">
    <button type="submit" class="btn-secondary">Rechercher</button>
    <?php if ($search): ?><a href="participants.php" class="btn-secondary">✕</a><?php endif; ?>
  </form>
  <button class="btn-primary" onclick="openModal('modalParticipant')">+ Nouveau participant</button>
</div>

<div class="card">
  <table class="data-table">
    <thead>
      <tr><th>Matricule</th><th>Nom complet</th><th>Poste</th><th>Direction</th><th>Email</th><th>Formations</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($participants)): ?>
      <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:var(--text-muted)">Aucun participant trouvé.</td></tr>
      <?php endif; ?>
      <?php foreach ($participants as $p): ?>
      <tr>
        <td><code style="font-size:.78rem;color:var(--text-muted)"><?= e($p['matricule']) ?></code></td>
        <td>
          <div style="display:flex;align-items:center;gap:.6rem">
            <div class="mini-avatar"><?= strtoupper(substr($p['nom'],0,1)) ?></div>
            <div>
              <div style="font-weight:500"><?= e($p['genre'].' '.$p['nom'].' '.$p['prenom']) ?></div>
              <div style="font-size:.75rem;color:var(--text-muted)"><?= e($p['email']) ?></div>
            </div>
          </div>
        </td>
        <td style="font-size:.84rem"><?= e($p['poste'] ?? '—') ?></td>
        <td style="font-size:.82rem;color:var(--text-muted)"><?= e($p['direction'] ?? '—') ?></td>
        <td style="font-size:.82rem"><?= e($p['email'] ?? '—') ?></td>
        <td><span class="badge-status badge-active"><?= $p['nb_formations'] ?> formation<?= $p['nb_formations']>1?'s':'' ?></span></td>
        <td>
          <div style="display:flex;gap:.3rem">
            <a class="btn-icon" href="participants.php?edit=<?= $p['id'] ?>" title="Modifier">✏️</a>
            <a class="btn-icon" href="participants.php?delete=<?= $p['id'] ?>"
               onclick="return confirm('Supprimer ce participant ?')" style="color:#EF4444">🗑</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="overlayParticipant" onclick="closeModal('modalParticipant')"></div>
<div class="modal <?= $editP?'open':'' ?>" id="modalParticipant">
  <div class="modal-header">
    <h3><?= $editP ? 'Modifier participant' : 'Nouveau participant' ?></h3>
    <button onclick="closeModal('modalParticipant')">✕</button>
  </div>
  <form method="POST">
    <?php if ($editP): ?><input type="hidden" name="id" value="<?= $editP['id'] ?>"><?php endif; ?>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group">
          <label>Matricule *</label>
          <input type="text" name="matricule" value="<?= e($editP['matricule']??'') ?>" required placeholder="SON-2025-XXX">
        </div>
        <div class="form-group">
          <label>Genre</label>
          <select name="genre" class="form-select">
            <?php foreach(['M.','Mme','Mlle'] as $g): ?>
            <option <?= ($editP['genre']??'M.')===$g?'selected':'' ?>><?= $g ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Nom *</label>
          <input type="text" name="nom" value="<?= e($editP['nom']??'') ?>" required placeholder="NOM">
        </div>
        <div class="form-group">
          <label>Prénom *</label>
          <input type="text" name="prenom" value="<?= e($editP['prenom']??'') ?>" required placeholder="Prénom">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?= e($editP['email']??'') ?>" placeholder="email@sonatrach.dz">
        </div>
        <div class="form-group">
          <label>Téléphone</label>
          <input type="text" name="telephone" value="<?= e($editP['telephone']??'') ?>" placeholder="0555 XX XX XX">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Poste</label>
          <input type="text" name="poste" value="<?= e($editP['poste']??'') ?>" placeholder="Ingénieur">
        </div>
        <div class="form-group">
          <label>Direction</label>
          <input type="text" name="direction" value="<?= e($editP['direction']??'') ?>" placeholder="Direction Exploration">
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" onclick="closeModal('modalParticipant')">Annuler</button>
      <button type="submit" class="btn-primary">💾 Enregistrer</button>
    </div>
  </form>
</div>
<?php if ($editP): ?>
<script>document.getElementById('overlayParticipant').classList.add('open');</script>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
