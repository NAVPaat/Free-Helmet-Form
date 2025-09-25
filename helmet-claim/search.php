<?php
require 'config.php';

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = $_POST['keyword'];
    $stmt = $pdo->prepare("SELECT * FROM claims WHERE name LIKE ? OR ic_number LIKE ?");
    $stmt->execute(["%$keyword%", "%$keyword%"]);
    $result = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Claim</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
  <h2>🔍 Search Claim</h2>
  <form method="POST">
    <input type="text" name="keyword" placeholder="Enter Name or IC" required>
    <button type="submit">Search</button>
  </form>
  <?php if ($result): ?>
    <table border="1" cellpadding="5">
      <tr><th>Name</th><th>IC</th><th>State</th><th>Claimed At</th><th>Picture</th></tr>
      <?php foreach ($result as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['ic_number']) ?></td>
        <td><?= htmlspecialchars($row['state']) ?></td>
        <td><?= htmlspecialchars($row['claimed_at']) ?></td>
        <td>
          <?php if ($row['profile_picture']): ?>
            <img src="uploads/<?= $row['profile_picture'] ?>" width="50">
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
