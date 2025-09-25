<?php
require '../config.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newLimit = (int)$_POST['monthly_limit'];
    $stmt = $pdo->prepare("UPDATE settings SET setting_value=? WHERE setting_key='monthly_limit'");
    $stmt->execute([$newLimit]);
    $message = "✅ Monthly limit updated to $newLimit.";
}

$stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key='monthly_limit' LIMIT 1");
$limit = (int)$stmt->fetch()['setting_value'];

include 'layout.php';
?>
<h2>⚙️ Settings</h2>
<?php if ($message): ?>
  <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<form method="POST" style="max-width:400px;">
  <div class="mb-3">
    <label for="monthly_limit" class="form-label">Monthly Helmet Limit</label>
    <input type="number" class="form-control" id="monthly_limit" name="monthly_limit" value="<?= $limit ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
</form>
<?php include 'layout_footer.php'; ?>
