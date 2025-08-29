<?php /* ======================= about.php (optional) ======================= */ ?>
<?php
require_once __DIR__ . '/db.php';

$total_don = $mysqli->query('SELECT COUNT(*) AS c FROM donations')->fetch_assoc()['c'] ?? 0;
$total_units = $mysqli->query('SELECT COALESCE(SUM(units),0) AS s FROM donations')->fetch_assoc()['s'] ?? 0;
$total_points = $mysqli->query('SELECT COALESCE(SUM(points),0) AS p FROM users')->fetch_assoc()['p'] ?? 0;

$me = current_user();
$my_last = null;
if ($me) {
    $stmt = $mysqli->prepare('SELECT blood_type, units, donated_on FROM donations WHERE user_id=? ORDER BY donated_on DESC, id DESC LIMIT 1');
    $stmt->bind_param('i', $me['id']); $stmt->execute(); $my_last = $stmt->get_result()->fetch_assoc(); $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About – BloodConnect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;600;700;800&family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
 body{margin:0;font-family:Poppins,system-ui;background:#0f0f12;color:#f7f7fb}
 .container{max-width:900px;margin:0 auto;padding:20px}
 .card{background:#12141b;border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:18px}
 .stat{display:inline-block;margin-right:16px}
 .btn{padding:10px 14px;border-radius:12px;background:#222;border:1px solid #444;color:#fff;cursor:pointer}
</style>
</head>
<body>
<div class="container">
  <h2>About BloodConnect</h2>
  <div class="card">
    <p><span class="stat">Total donations: <strong><?php echo (int)$total_don; ?></strong></span>
       <span class="stat">Units pledged: <strong><?php echo (int)$total_units; ?></strong></span>
       <span class="stat">Community points: <strong><?php echo (int)$total_points; ?></strong></span></p>
  </div>

  <?php if ($me): ?>
  <div class="card" style="margin-top:16px">
    <h3>Your latest donation</h3>
    <?php if ($my_last): ?>
      <p>Blood Group: <strong><?php echo e($my_last['blood_type']); ?></strong> · Units: <strong><?php echo (int)$my_last['units']; ?></strong> · Date: <strong><?php echo e($my_last['donated_on']); ?></strong></p>
      <p>You currently have <strong><?php echo (int)$me['points']; ?></strong> points.</p>
    <?php else: ?>
      <p>No donations recorded yet. Make your first donation from <a class="btn" href="profile.php">Profile</a>.</p>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <p style="margin-top:18px"><a class="btn" href="index.html#home">Back to Home</a></p>
</div>
</body>
</html>
