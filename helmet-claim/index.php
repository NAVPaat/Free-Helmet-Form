<?php
require 'config.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['name'];
    $ic     = $_POST['ic'];
    $state  = $_POST['state'];

    // Profile picture upload
    $picPath = null;
    if (!empty($_FILES['profile_pic']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $picPath = $targetDir . time() . "_" . basename($_FILES['profile_pic']['name']);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $picPath);
    }

    // Check if user already claimed today
    $stmt = $pdo->prepare("SELECT * FROM claims WHERE ic_number = ? AND DATE(date_claimed) = CURDATE()");
    $stmt->execute([$ic]);
    $exists = $stmt->fetch();

    if ($exists) {
        $message = "❌ You already claimed a helmet today.";
    } else {
        // Insert claim
        $stmt = $pdo->prepare("INSERT INTO claims (ic_number, full_name, state, profile_pic) VALUES (?, ?, ?, ?)");
        $stmt->execute([$ic, $name, $state, $picPath]);
        $message = "✅ Claim submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Helmet Claim Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">
  <div class="container" style="max-width:600px;">
    <h2 class="mb-4">🪖 Free Helmet Claim Form</h2>

    <?php if ($message): ?>
      <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">IC Number</label>
        <input type="text" name="ic" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">State</label>
        <select name="state" class="form-select" required>
          <option value="">-- Select State --</option>
          <option>Johor</option>
          <option>Kedah</option>
          <option>Kelantan</option>
          <option>Melaka</option>
          <option>Negeri Sembilan</option>
          <option>Pahang</option>
          <option>Penang</option>
          <option>Perak</option>
          <option>Perlis</option>
          <option>Sabah</option>
          <option>Sarawak</option>
          <option>Selangor</option>
          <option>Terengganu</option>
          <option>WP Kuala Lumpur</option>
          <option>WP Putrajaya</option>
          <option>WP Labuan</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Profile Picture</label>
        <input type="file" name="profile_pic" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary">Submit Claim</button>
    </form>
  </div>
</body>
</html>
