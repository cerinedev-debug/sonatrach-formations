<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Attestation <?= e($att['numero']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@700&family=Georgia&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: Georgia, serif; background: white; color: #111; }

    .att-doc {
      max-width: 780px; margin: 2rem auto; padding: 3rem 4rem;
      border: 1px solid #ddd; position: relative;
    }

    .att-doc::before {
      content: '';
      position: absolute; top:0; left:0; right:0; height:6px;
      background: linear-gradient(90deg, #1A1A1A 60%, #F97316 100%);
    }

    .att-header {
      display: flex; align-items: center; gap: 1.5rem;
      padding-bottom: 1.5rem; border-bottom: 2px solid #eee; margin-bottom: 2rem;
    }

    .att-logo svg { width:60px; height:60px; }

    .att-company h1 {
      font-family: 'Roboto Condensed', sans-serif;
      font-size: 1.7rem; font-weight:700; color:#1A1A1A; letter-spacing:0.12em;
    }
    .att-company p { font-size:0.72rem; color:#666; line-height:1.6; margin-top:0.3rem; }

    .att-title {
      text-align:center; font-size:1.4rem; font-weight:bold;
      letter-spacing:0.15em; color:#1A1A1A;
      border:2px solid #1A1A1A; padding:0.85rem;
      margin-bottom:2.5rem; text-transform:uppercase; background:#F9F9F9;
    }

    .att-body { font-size:0.95rem; line-height:2; color:#2A2A2A; }

    .att-name {
      font-family: 'Roboto Condensed', sans-serif;
      font-size:1.7rem; font-weight:700; text-align:center;
      padding:0.4rem 0; border-bottom:2.5px solid #F97316;
      margin:0.8rem 0 1rem; letter-spacing:0.04em;
    }

    .att-formation {
      font-size:1.1rem; font-weight:bold; font-style:italic;
      text-align:center; background:#F5F5F5;
      border-left:5px solid #F97316;
      padding:0.7rem 1.2rem; margin:0.8rem 0; color:#1A1A1A;
    }

    .att-details {
      display:grid; grid-template-columns:1fr 1fr;
      gap:0.5rem 3rem; background:#F8F9FA;
      border:1px solid #eee; padding:1rem 1.5rem;
      border-radius:6px; margin:1.2rem 0; font-size:0.9rem;
    }

    .att-footer {
      display:flex; justify-content:space-between; align-items:flex-end;
      margin-top:3rem; padding-top:1.5rem; border-top:1px solid #ddd;
    }

    .sign-block p { font-size:0.85rem; color:#555; }
    .sign-line { width:160px; border-bottom:1px solid #333; margin-bottom:0.5rem; }

    .qr-box {
      width:80px; height:80px; border:2px dashed #ccc; border-radius:6px;
      display:flex; align-items:center; justify-content:center;
      font-size:0.65rem; color:#aaa; text-align:center;
    }

    .watermark {
      position:fixed; top:50%; left:50%; transform:translate(-50%,-50%) rotate(-30deg);
      font-size:5rem; color:rgba(249,115,22,0.04); font-family:'Roboto Condensed',sans-serif;
      font-weight:700; letter-spacing:0.1em; pointer-events:none; white-space:nowrap;
    }

    @media print {
      body { margin:0; }
      .att-doc { margin:0; border:none; max-width:100%; }
      .no-print { display:none; }
    }
  </style>
</head>
<body>

<div class="watermark">SONATRACH</div>

<div class="att-doc" id="attDoc">

  <div class="att-header">
    <div class="att-logo">
      <svg viewBox="0 0 48 48" fill="none">
        <path d="M24 4L44 38H4L24 4Z" fill="#F97316" opacity="0.9"/>
        <path d="M24 14L38 38H10L24 14Z" fill="#1A1A1A" opacity="0.7"/>
        <circle cx="24" cy="28" r="5" fill="white"/>
      </svg>
    </div>
    <div class="att-company">
      <h1>SONATRACH</h1>
      <p>Société Nationale pour la Recherche, la Production, le Transport,<br>
         la Transformation et la Commercialisation des Hydrocarbures<br>
         <strong>Direction des Ressources Humaines</strong></p>
    </div>
  </div>

  <div class="att-title">ATTESTATION DE FORMATION</div>

  <div class="att-body">
    <p>La Direction des Ressources Humaines de <strong>SONATRACH</strong> atteste que :</p>

    <div class="att-name"><?= e($att['participant_nom']) ?></div>

    <p>Matricule : <strong><?= e($att['matricule']) ?></strong>
       &nbsp;·&nbsp; Poste : <strong><?= e($att['poste'] ?? '—') ?></strong>
       &nbsp;·&nbsp; Direction : <strong><?= e($att['direction'] ?? '—') ?></strong>
    </p>
    <br>
    <p>A suivi et validé avec succès la formation intitulée :</p>

    <div class="att-formation"><?= e($att['titre']) ?></div>

    <div class="att-details">
      <div><strong>Domaine :</strong> <?= e($att['domaine']) ?></div>
      <div><strong>Durée :</strong> <?= e($att['duree_heures']) ?> heures</div>
      <div><strong>Du :</strong> <?= date('d/m/Y', strtotime($att['date_debut'])) ?></div>
      <div><strong>Au :</strong> <?= date('d/m/Y', strtotime($att['date_fin'])) ?></div>
      <div><strong>Lieu :</strong> <?= e($att['lieu'] ?? '—') ?></div>
      <?php if ($att['note_finale']): ?>
      <div><strong>Note obtenue :</strong> <?= number_format($att['note_finale'],1) ?>/20</div>
      <?php endif; ?>
    </div>

    <p>Cette attestation est délivrée pour servir et valoir ce que de droit.</p>
  </div>

  <div class="att-footer">
    <div class="sign-block">
      <div class="sign-line"></div>
      <p><strong>Le Directeur des Ressources Humaines</strong></p>
      <p style="margin-top:.2rem;font-size:.8rem">Fait à Alger, le <?= date('d/m/Y', strtotime($att['date_emission'])) ?></p>
      <p style="margin-top:.3rem;font-size:.75rem;color:#999">Réf. : <?= e($att['numero']) ?></p>
    </div>
    <div style="text-align:center">
      <div class="qr-box">QR<br>CODE<br><small><?= e($att['numero']) ?></small></div>
      <p style="font-size:.65rem;color:#aaa;margin-top:.3rem">Vérification en ligne</p>
    </div>
  </div>

</div>

<div class="no-print" style="text-align:center;margin:1.5rem;font-family:sans-serif">
  <button onclick="window.print()" style="padding:.7rem 1.8rem;background:#F97316;color:white;border:none;border-radius:6px;font-size:.9rem;cursor:pointer;font-weight:600">
    🖨 Imprimer / Sauvegarder PDF
  </button>
  <button onclick="window.close()" style="margin-left:.8rem;padding:.7rem 1.4rem;background:#1E232E;color:#aaa;border:1px solid #333;border-radius:6px;font-size:.9rem;cursor:pointer">
    Fermer
  </button>
</div>

</body>
</html>
