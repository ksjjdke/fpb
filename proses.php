<?php
function euclidean($a, $b) {
    $langkah = [];
    while ($b != 0) {
        $r = $a % $b;
        $langkah[] = "FPB($a, $b) → $a mod $b = $r";
        $a = $b;
        $b = $r;
    }
    $langkah[] = "FPB = $a";
    return ['fpb' => $a, 'langkah' => $langkah];
}

$a_input = trim($_POST['nilai_a'] ?? '');
$b_input = trim($_POST['nilai_b'] ?? '');

if (!is_numeric($a_input) || !is_numeric($b_input) ||
    (int)$a_input < 1 || (int)$b_input < 1) {
    header('Location: index.html?error=1');
    exit;
}

$hasil      = euclidean((int)$a_input, (int)$b_input);
$fpb        = $hasil['fpb'];
$langkah    = $hasil['langkah'];
$keterangan = ($fpb == 1) ? 'Kedua angka RELATIF PRIMA' : 'TIDAK RELATIF PRIMA';
$badge_class = ($fpb == 1) ? 'prima' : 'tidak';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil FPB</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: sans-serif; background: #f4f4f4;
           display: flex; justify-content: center; padding: 2rem 1rem; }
    .card { background: white; border-radius: 12px; padding: 2rem;
            width: 100%; max-width: 460px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    h1 { font-size: 20px; font-weight: 600; margin-bottom: 1.5rem; }
    .fpb-val { font-size: 48px; font-weight: 700; color: #222; }
    .label { font-size: 13px; color: #888; margin-bottom: 4px; }
    .badge { display: inline-block; margin-top: 10px; padding: 5px 14px;
             border-radius: 8px; font-size: 13px; font-weight: 600; }
    .prima { background: #e6f4ea; color: #1e6e3a; }
    .tidak { background: #fce8e6; color: #a31515; }
    .steps { margin-top: 1.5rem; background: #f8f8f8; border-radius: 8px; padding: 1rem; }
    .steps h3 { font-size: 12px; color: #999; text-transform: uppercase;
                letter-spacing: .05em; margin-bottom: 8px; }
    .step { font-size: 13px; font-family: monospace; color: #555; padding: 2px 0; }
    .back { display: block; margin-top: 1.5rem; text-align: center;
            padding: 10px; background: #222; color: white; border-radius: 8px;
            text-decoration: none; font-size: 14px; font-weight: 600; }
    .back:hover { background: #444; }
    .info { font-size: 14px; color: #444; margin-bottom: 1rem; }
  </style>
</head>
<body>
<div class="card">
  <h1>Hasil FPB</h1>

  <p class="info">
    FPB dari <strong><?= (int)$a_input ?></strong> dan
    <strong><?= (int)$b_input ?></strong>
  </p>

  <p class="label">Hasil FPB</p>
  <p class="fpb-val"><?= $fpb ?></p>
  <span class="badge <?= $badge_class ?>">
    <?= htmlspecialchars($keterangan) ?>
  </span>

  <div class="steps">
    <h3>Langkah Euclidean</h3>
    <?php foreach ($langkah as $step): ?>
      <div class="step"><?= htmlspecialchars($step) ?></div>
    <?php endforeach; ?>
  </div>

  <a href="index.html" class="back">← Hitung Ulang</a>
</div>
</body>
</html>