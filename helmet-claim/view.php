<?php
require 'config.php';
$ic = trim($_GET['ic'] ?? '');
if ($ic === '') {
header('Location: search.php'); exit;
}
$stmt = $pdo->prepare('SELECT * FROM claims WHERE ic = ? LIMIT 1');
$stmt->execute([$ic]);
$r = $stmt->fetch();
if (!$r) {
$notfound = true;
}
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>View Claim</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-5">
<?php if (!empty($notfound)): ?>
<div class="alert alert-danger">Record not found.</div>
<a href="search.php" class="btn btn-secondary">Back</a>
<?php else: ?>
<h1 class="mb-4">Claim Detail</h1>
<div class="card p-4">
<div class="row">
<div class="col-md-3 text-center">
<?php if ($r['profile_pic']): ?>
<img src="<?php echo htmlspecialchars($r['profile_pic']); ?>" class="img-fluid rounded">
<?php else: ?>
<div style="width:150px;height:150px;background:#f1f1f1;display:flex;align-items:center;justify-content:center;border-radius:8px;">No photo</div>
<?php endif; ?>
</div>
<div class="col-md-9">
<h3><?php echo htmlspecialchars($r['name']); ?></h3>
<p><strong>IC:</strong> <?php echo htmlspecialchars($r['ic']); ?></p>
<p><strong>State:</strong> <?php echo htmlspecialchars($r['state']); ?></p>
<p><strong>Claimed at:</strong> <?php echo htmlspecialchars($r['claimed_at']); ?></p>
<a href="search.php?q=<?php echo urlencode($r['ic']); ?>" class="btn btn-outline-secondary">Back to search</a>
</div>
</div>
</div>
<?php endif; ?>
</div>
</body>
</html>