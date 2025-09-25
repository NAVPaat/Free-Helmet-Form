<?php
require '../config.php';

// Get monthly limit
$stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key='monthly_limit' LIMIT 1");
$limit = (int)$stmt->fetch()['setting_value'];

// Count current month claims
$monthStart = date('Y-m-01 00:00:00');
$monthEnd   = date('Y-m-t 23:59:59');
$stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM claims WHERE claimed_at BETWEEN ? AND ?");
$stmt->execute([$monthStart, $monthEnd]);
$count = $stmt->fetch()['cnt'];

include 'layout.php';
?>
<h2>📊 Dashboard</h2>
<p><strong>Total Claims This Month:</strong> <?= $count ?> / <?= $limit ?></p>
<div class="progress" style="max-width:400px;">
  <div class="progress-bar" role="progressbar" style="width: <?= ($limit>0? ($count/$limit*100) : 0) ?>%">
       <?= round(($limit>0? ($count/$limit*100) : 0),1) ?>%
  </div>
</div>
<?php include 'layout_footer.php'; ?>
