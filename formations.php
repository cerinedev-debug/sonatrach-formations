<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Formations';

requireRole('admin', 'formateur');
$pdo = getDB();

// ── DELETE ──────────────────────────────────────────────
if (isset($_GET['delete']) && isAdmin()) {
    $stmt = $pdo->prepare("DELETE FROM formations WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'Formation supprimée avec succès.');
    header('Location: formations.php'); exit;
}

// ── ADD / EDIT ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $id      = (int)($_POST['id'] ?? 0);
    $code    = trim($_POST['code'] ?? '');
    $titre   = trim($_POST['titre'] ?? '');
    $desc    = trim($_POST['description'] ?? '');
    $domaine = $_POST['domaine'] ?? 'Autre';
    $formateur_id = (int)($_POST['formateur_id'] ?? 0) ?: null;
    $lieu    = trim($_POST['lieu'] ?? '');
    $debut   = $_POST['date_debut'] ?? '';
    $fin     = $_POST['date_fin'] ?? '';
    $duree   = (int)($_POST['duree_heures'] ?? 0);
    $places  = (int)($_POST['places_max'] ?? 20);
    $statut  = $_POST['statut'] ?? 'Planifiée';

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE formations SET code=?,titre=?,description=?,domaine=?,formateur_id=?,lieu=?,date_debut=?,date_fin=?,duree_heures=?,places_max=?,statut=? WHERE id=?");
        $stmt->execute([$code,$titre,$desc,$domaine,$formateur_id,$lieu,$debut,$fin,$duree,$places,$statut,$id]);
        setFlash('success', 'Formation modifiée avec succès.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO formations (code,titre,description,domaine,formateur_id,lieu,date_debut,date_fin,duree_heures,places_max,statut) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$code,$titre,$desc,$domaine,$formateur_id,$lieu,$debut,$fin,$duree,$places,$statut]);
        setFlash('success', 'Formation ajoutée avec succès.');
    }
    header('Location: formations.php'); exit;
}

// ── FETCH DATA ───────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
$sql = "SELECT f.*,
               CONCAT(u.nom,' ',u.prenom) AS formateur_nom,
               (SELECT COUNT(*) FROM affectations a WHERE a.formation_id=f.id) AS nb_inscrits
        FROM formations f
        LEFT JOIN utilisateurs u ON u.id = f.formateur_id
        WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (f.titre LIKE ? OR f.domaine LIKE ? OR f.code LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}
$sql .= " ORDER BY f.created_at DESC";
$formations = $pdo->prepare($sql);
$formations->execute($params);
$formations = $formations->fetchAll();

// Formateurs pour le select
$formateurs = $pdo->query("SELECT id, CONCAT(nom,' ',prenom) AS nom_complet FROM utilisateurs WHERE role='formateur'")->fetchAll();

// Formation à éditer
$editFormation = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM formations WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editFormation = $stmt->fetch();
}

include __DIR__ . '/../includes/header.php';
?>

<!-- TOOLBAR -->
<div class="section-toolbar">
  <form method="GET" style="display:flex;gap:.6rem;flex:1">
    <input type="text" name="q" value="<?= e($search) ?>" placeholder="🔍  Rechercher formation, domaine, code..." class="search-input">
    <button type="submit" class="btn-secondary">Rechercher</button>
    <?php if ($search): ?><a href="formations.php" class="btn-secondary">✕ Effacer</a><?php endif; ?>
  </form>
  <?php if (isAdmin()): ?>
  <button class="btn-primary" onclick="openModal('modalFormation')">+ Nouvelle formation</button>
  <?php endif; ?>
</div>

<!-- TABLE -->
<div class="card">
  <table class="data-table">
    <thead>
      <tr>
        <th>Code</th><th>Titre</th><th>Domaine</th><th>Formateur</th>
        <th>Dates</th><th>Durée</th><th>Places</th><th>Statut</th>
        <?php if(isAdmin()): ?><th>Actions</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($formations)): ?>
      <tr><td colspan="9" style="text-align:center;padding:2.5rem;color:var(--text-muted)">Aucune formation trouvée.</td></tr>
      <?php endif; ?>
      <?php foreach ($formations as $f):
        $cls = ['En cours'=>'badge-active','Terminée'=>'badge-completed','Planifiée'=>'badge-pending','Annulée'=>'badge-cancelled'];
        $c   = $cls[$f['statut']] ?? 'badge-pending';
        $pct = $f['places_max'] > 0 ? round($f['nb_inscrits']/$f['places_max']*100) : 0;
        $barColor = $pct >= 90 ? '#EF4444' : ($pct >= 60 ? '#F97316' : '#22C55E');
      ?>
      <tr>
        <td><code style="font-size:.78rem;color:var(--text-muted)"><?= e($f['code']) ?></code></td>
        <td>
          <div style="font-weight:500"><?= e($f['titre']) ?></div>
          <div style="font-size:.75rem;color:var(--text-muted)">📍 <?= e($f['lieu']) ?></div>
        </td>
        <td><span class="domaine-badge"><?= e($f['domaine']) ?></span></td>
        <td style="font-size:.84rem"><?= e($f['formateur_nom'] ?? '—') ?></td>
        <td style="font-size:.8rem;color:var(--text-muted);white-space:nowrap">
          <?= date('d/m/Y', strtotime($f['date_debut'])) ?><br>
          <?= date('d/m/Y', strtotime($f['date_fin'])) ?>
        </td>
        <td style="text-align:center"><?= $f['duree_heures'] ?>h</td>
        <td style="min-width:90px">
          <div style="display:flex;align-items:center;gap:.4rem">
            <div style="flex:1;height:5px;background:var(--surface3);border-radius:3px">
              <div style="height:100%;width:<?= $pct ?>%;background:<?= $barColor ?>;border-radius:3px"></div>
            </div>
            <span style="font-size:.75rem;white-space:nowrap"><?= $f['nb_inscrits'] ?>/<?= $f['places_max'] ?></span>
          </div>
        </td>
        <td><span class="badge-status <?= $c ?>"><?= e($f['statut']) ?></span></td>
        <?php if(isAdmin()): ?>
        <td>
          <div style="display:flex;gap:.3rem">
            <a class="btn-icon" href="formations.php?edit=<?= $f['id'] ?>" title="Modifier">✏️</a>
            <a class="btn-icon" href="formations.php?delete=<?= $f['id'] ?>"
               onclick="return confirm('Supprimer cette formation ?')" style="color:#EF4444" title="Supprimer">🗑</a>
          </div>
        </td>
        <?php endif; ?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- MODAL AJOUT / MODIFICATION -->
<?php if (isAdmin()): ?>
<div class="modal-overlay" id="overlayFormation" onclick="closeModal('modalFormation')"></div>
<div class="modal <?= $editFormation ? 'open' : '' ?>" id="modalFormation">
  <div class="modal-header">
    <h3><?= $editFormation ? 'Modifier la formation' : 'Nouvelle formation' ?></h3>
    <button onclick="closeModal('modalFormation')">✕</button>
  </div>
  <form method="POST" action="">
    <?php if ($editFormation): ?>
    <input type="hidden" name="id" value="<?= $editFormation['id'] ?>">
    <?php endif; ?>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group">
          <label>Code *</label>
          <input type="text" name="code" value="<?= e($editFormation['code'] ?? '') ?>" required placeholder="F006">
        </div>
        <div class="form-group">
          <label>Domaine *</label>
          <select name="domaine" class="form-select">
            <?php foreach (['HSE','Technique','Management','Informatique','Langue','Autre'] as $d): ?>
            <option <?= ($editFormation['domaine'] ?? '') === $d ? 'selected' : '' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Titre *</label>
        <input type="text" name="titre" value="<?= e($editFormation['titre'] ?? '') ?>" required placeholder="Titre de la formation">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Formateur</label>
          <select name="formateur_id" class="form-select">
            <option value="">— Sélectionner —</option>
            <?php foreach ($formateurs as $fm): ?>
            <option value="<?= $fm['id'] ?>" <?= ($editFormation['formateur_id'] ?? '') == $fm['id'] ? 'selected' : '' ?>>
              <?= e($fm['nom_complet']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Lieu</label>
          <input type="text" name="lieu" value="<?= e($editFormation['lieu'] ?? '') ?>" placeholder="Salle A3 - Siège">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Date début *</label>
          <input type="date" name="date_debut" value="<?= e($editFormation['date_debut'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label>Date fin *</label>
          <input type="date" name="date_fin" value="<?= e($editFormation['date_fin'] ?? '') ?>" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Durée (heures)</label>
          <input type="number" name="duree_heures" value="<?= e($editFormation['duree_heures'] ?? 0) ?>" min="0">
        </div>
        <div class="form-group">
          <label>Places max</label>
          <input type="number" name="places_max" value="<?= e($editFormation['places_max'] ?? 20) ?>" min="1">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Statut</label>
          <select name="statut" class="form-select">
            <?php foreach (['Planifiée','En cours','Terminée','Annulée'] as $s): ?>
            <option <?= ($editFormation['statut'] ?? 'Planifiée') === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Objectifs de la formation..."><?= e($editFormation['description'] ?? '') ?></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" onclick="closeModal('modalFormation')">Annuler</button>
      <button type="submit" class="btn-primary">💾 Enregistrer</button>
    </div>
  </form>
</div>

<?php if ($editFormation): ?>
<script>
  document.getElementById('overlayFormation').classList.add('open');
</script>
<?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
