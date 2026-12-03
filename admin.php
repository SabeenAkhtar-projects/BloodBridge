<?php
$page_title = 'Admin Panel';
require_once 'includes/header.php';

if (!is_admin()) { header("Location: login.php"); exit; }
$msg = '';

// Actions
if (isset($_GET['close_req'])) {
    $id = (int)$_GET['close_req'];
    $conn->query("UPDATE blood_requests SET status='Fulfilled' WHERE id=$id");
    $msg = "Request #$id marked as fulfilled.";
}
if (isset($_GET['del_donor'])) {
    $id = (int)$_GET['del_donor'];
    $conn->query("DELETE FROM donors WHERE id=$id");
    $msg = "Donor #$id removed.";
}

// Analytics: donors per blood group
$by_group = $conn->query("SELECT blood_group, COUNT(*) c FROM donors GROUP BY blood_group ORDER BY c DESC");
// Donations per month (last 6 months)
$trend = $conn->query("SELECT DATE_FORMAT(donation_date,'%Y-%m') m, COUNT(*) c FROM donations WHERE donation_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY m ORDER BY m");
// Open requests by urgency
$by_urgency = $conn->query("SELECT urgency, COUNT(*) c FROM blood_requests WHERE status='Open' GROUP BY urgency");

$donors = $conn->query("SELECT * FROM donors ORDER BY created_at DESC LIMIT 50");
$requests = $conn->query("SELECT * FROM blood_requests ORDER BY created_at DESC LIMIT 30");
?>
<h2 class="section-title">🛠️ Admin <span class="accent">Panel</span></h2>
<?php if ($msg): ?><div class="alert alert-success"><?php echo esc($msg); ?></div><?php endif; ?>

<h3 class="section-title" style="font-size:1.15rem">📊 Donors by Blood Group</h3>
<div class="table-wrap" style="margin-bottom:24px">
<table><tr><th>Blood Group</th><th>Donors</th></tr>
<?php $shortage = []; while ($r = $by_group->fetch_assoc()): if ($r['c'] < 3) $shortage[] = $r['blood_group']; ?>
<tr><td><span class="badge badge-group"><?php echo esc($r['blood_group']); ?></span></td><td><?php echo (int)$r['c']; ?></td></tr>
<?php endwhile; ?></table>
</div>
<?php if ($shortage): ?>
<div class="alert alert-error">⚠️ Low donor count for: <strong><?php echo esc(implode(', ', $shortage)); ?></strong> — run a targeted camp!</div>
<?php endif; ?>

<h3 class="section-title" style="font-size:1.15rem">📈 Donations — Last 6 Months</h3>
<div class="table-wrap" style="margin-bottom:24px">
<table><tr><th>Month</th><th>Donations</th></tr>
<?php while ($r = $trend->fetch_assoc()): ?>
<tr><td><?php echo esc($r['m']); ?></td><td><?php echo (int)$r['c']; ?></td></tr>
<?php endwhile; ?></table>
</div>

<h3 class="section-title" style="font-size:1.15rem">🆘 Manage Blood Requests</h3>
<div class="table-wrap" style="margin-bottom:24px">
<table>
<tr><th>Patient</th><th>Group</th><th>Units</th><th>City</th><th>Urgency</th><th>Status</th><th>Action</th></tr>
<?php while ($r = $requests->fetch_assoc()): ?>
<tr>
    <td><?php echo esc($r['patient_name']); ?></td>
    <td><span class="badge badge-group"><?php echo esc($r['blood_group']); ?></span></td>
    <td><?php echo (int)$r['units_needed']; ?></td>
    <td><?php echo esc($r['city']); ?></td>
    <td><span class="badge badge-<?php echo strtolower($r['urgency']); ?>"><?php echo esc($r['urgency']); ?></span></td>
    <td><?php echo esc($r['status']); ?></td>
    <td><?php if ($r['status'] === 'Open'): ?><a href="?close_req=<?php echo (int)$r['id']; ?>" class="btn btn-blue btn-sm">Mark Fulfilled</a><?php endif; ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<h3 class="section-title" style="font-size:1.15rem">👥 Manage Donors</h3>
<div class="table-wrap">
<table>
<tr><th>Name</th><th>Group</th><th>City</th><th>Phone</th><th>Donations</th><th>Available</th><th>Action</th></tr>
<?php while ($d = $donors->fetch_assoc()): ?>
<tr>
    <td><?php echo esc($d['full_name']); ?></td>
    <td><span class="badge badge-group"><?php echo esc($d['blood_group']); ?></span></td>
    <td><?php echo esc($d['city']); ?></td>
    <td><?php echo esc($d['phone']); ?></td>
    <td><?php echo (int)$d['total_donations']; ?></td>
    <td><?php echo $d['is_available'] ? '🟢' : '🔴'; ?></td>
    <td><a href="?del_donor=<?php echo (int)$d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove this donor?')">Remove</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php require_once 'includes/footer.php'; ?>
