<?php /* ======================= dashboard.php (Hospital only) ======================= */ ?>
<?php
require_once __DIR__ . '/auth.php';
require_hospital();
$u = current_user();

// Fetch recent donations linked to this hospital by name
$stmt = $mysqli->prepare('SELECT donor_name, blood_type, units, donated_on FROM donations WHERE hospital_name=? ORDER BY donated_on DESC, id DESC LIMIT 25');
$stmt->bind_param('s', $u['fullname']);
$stmt->execute(); $donRes = $stmt->get_result();

// Fetch this hospital's open requests
$reqRes = $mysqli->prepare('SELECT * FROM blood_requests WHERE hospital_user_id=? ORDER BY created_at DESC');
$reqRes->bind_param('i', $u['id']);
$reqRes->execute(); $reqRows = $reqRes->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hospital Dashboard – BloodConnect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;600;700;800&family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
 body{margin:0;font-family:Poppins,system-ui;background:#0f0f12;color:#f7f7fb}
 .container{max-width:1100px;margin:0 auto;padding:20px}
 .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
 .card{background:#12141b;border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:18px}
 .btn{padding:10px 14px;border-radius:12px;background:linear-gradient(180deg,#e21b3c,#b5122c);border:1px solid #ff5876;color:#fff;cursor:pointer}
 table{width:100%;border-collapse:collapse}
 th,td{padding:8px 10px;border-bottom:1px dashed rgba(255,255,255,.1)}
 .flash{margin-bottom:12px;color:#ffd18b}
</style>
</head>
<body>
<div class="container">
  <h2>Welcome, <?php echo e($u['fullname']); ?> 👋</h2>
  <p class="flash"><?php echo e($_SESSION['flash'] ?? ''); unset($_SESSION['flash']); ?></p>

  <div class="grid">
    <div class="card">
      <h3>Quick Actions</h3>
      <form action="donate.php" method="post" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <input type="hidden" name="hospital_name" value="<?php echo e($u['fullname']); ?>">
        <div><label>Donor Name</label><input name="donor_name" required></div>
        <div><label>Blood Group</label>
          <select name="blood_type" required>
            <option value="">Select</option><option>A+</option><option>A-</option><option>B+</option><option>B-</option>
            <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
          </select>
        </div>
        <div><label>Units</label><input type="number" name="units" min="1" max="5" required></div>
        <div><label>Date</label><input type="date" name="donated_on" value="<?php echo date('Y-m-d'); ?>" required></div>
        <div style="grid-column:1/-1"><label>Remarks</label><input name="remarks" placeholder="Optional notes"></div>
        <div style="grid-column:1/-1"><button class="btn" type="submit">Log Donation</button></div>
      </form>
    </div>

    <div class="card">
      <h3>Create Blood Request</h3>
      <form action="blood_request.php" method="post" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <input type="hidden" name="action" value="create">
        <div><label>Blood Group</label>
          <select name="blood_type" required>
            <option value="">Select</option><option>A+</option><option>A-</option><option>B+</option><option>B-</option>
            <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
          </select>
        </div>
        <div><label>Units Needed</label><input type="number" name="units_needed" min="1" required></div>
        <div style="grid-column:1/-1"><label>Needed By</label><input type="date" name="needed_by" required></div>
        <div style="grid-column:1/-1"><button class="btn" type="submit">Post Request</button></div>
      </form>
    </div>
  </div>

  <div class="card" style="margin-top:16px">
    <h3>Recent Donations @ <?php echo e($u['fullname']); ?></h3>
    <table>
      <thead><tr><th>Donor</th><th>Blood</th><th>Units</th><th>Date</th></tr></thead>
      <tbody>
      <?php while($row = $donRes->fetch_assoc()): ?>
        <tr>
          <td><?php echo e($row['donor_name']); ?></td>
          <td><?php echo e($row['blood_type']); ?></td>
          <td><?php echo (int)$row['units']; ?></td>
          <td><?php echo e($row['donated_on']); ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <div class="card" style="margin-top:16px">
    <h3>Your Blood Requests</h3>
    <table>
      <thead><tr><th>Blood</th><th>Units</th><th>Needed By</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($r = $reqRows->fetch_assoc()): ?>
        <tr>
          <td><?php echo e($r['blood_type']); ?></td>
          <td><?php echo (int)$r['units_needed']; ?></td>
          <td><?php echo e($r['needed_by']); ?></td>
          <td><?php echo e($r['status']); ?></td>
          <td>
            <?php if ($r['status'] !== 'cancelled'): ?>
            <form action="blood_request.php" method="post" style="display:inline">
              <input type="hidden" name="action" value="cancel">
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <button class="btn" type="submit">Cancel</button>
            </form>
            <?php endif; ?>
            <?php if ($r['status'] === 'open'): ?>
            <form action="blood_request.php" method="post" style="display:inline">
              <input type="hidden" name="action" value="fulfil">
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <button class="btn" type="submit">Mark Fulfilled</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <p style="margin-top:18px"><a class="btn" href="logout.php">Logout</a> &nbsp; <a class="btn" href="index.html#home">Home</a></p>
</div>
</body>
</html>
<?php $stmt->close(); $reqRes->close(); ?>


