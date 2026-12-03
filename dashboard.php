<?php
$page_title = 'My Dashboard';
require_once 'includes/header.php';

if (!is_logged_in()) { header("Location: login.php"); exit; }

$donor_id = $_SESSION['donor_id'];
$msg = '';

$stmt = $conn->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->bind_param("i", $donor_id);
$stmt->execute();
$donor = $stmt->get_result()->fetch_assoc();

// Log a new donation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['log_donation'])) {
    $loc = trim($_POST['location'] ?? '');
    $date = $_POST['donation_date'] ?? date('Y-m-d');
    if ($loc && is_eligible($donor['last_donation_date'])) {
        $s = $conn->prepare("INSERT INTO donations (donor_id, donation_date, location) VALUES (?,?,?)");
        $s->bind_param("iss", $donor_id, $date, $loc);
        $s->execute();
        $u = $conn->prepare("UPDATE donors SET last_donation_date = ?, total_donations = total_donations + 1 WHERE id = ?");
        $u->bind_param("si", $date, $donor_id);
        $u->execute();
        $msg = 'Donation logged. Thank you, hero! 🩸';
        $donor['last_donation_date'] = $date;
        $donor['total_donations']++;
    } else {
        $msg = 'Cannot log donation — you are not eligible yet (90-day gap required).';
    }
}

// Toggle availability
if (isset($_GET['toggle'])) {
    $new = $donor['is_available'] ? 0 : 1;
    $conn->query("UPDATE donors SET is_available = $new WHERE id = $donor_id");
    $donor['is_available'] = $new;
    header("Location: dashboard.php");
    exit;
}

// Volunteer for a camp
if (isset($_GET['volunteer'])) {
    $camp_id = (int)$_GET['volunteer'];
    $conn->query("INSERT IGNORE INTO camp_volunteers (camp_id, donor_id) VALUES ($camp_id, $donor_id)");
    header("Location: dashboard.php#camps");
    exit;
}

$eligible = is_eligible($donor['last_donation_date']);
$days = days_since_last_donation($donor['last_donation_date']);
$next_date = $donor['last_donation_date'] ? date('Y-m-d', strtotime($donor['last_donation_date'] . ' +90 days')) : null;

// Badge level
$n = (int)$donor['total_donations'];
$badge = $n >= 10 ? '🏆 Platinum Donor' : ($n >= 5 ? '🥇 Gold Donor' : ($n >= 3 ? '🥈 Silver Donor' : ($n >= 1 ? '🥉 Bronze Donor' : '🌱 New Donor')));

// Matching urgent requests (same group + city)
$m = $conn->prepare("SELECT * FROM blood_requests WHERE status='Open' AND blood_group = ? AND city LIKE ? AND urgency IN ('Urgent','Critical') ORDER BY created_at DESC LIMIT 5");
$like = "%{$donor['city']}%";
$m->bind_param("ss", $donor['blood_group'], $like);
$m->execute();
$matches = $m->get_result();

// Donation history
$h = $conn->prepare("SELECT * FROM donations WHERE donor_id = ? ORDER BY donation_date DESC");
$h->bind_param("i", $donor_id);
$h->execute();
$history = $h->get_result();

// Upcoming camps
$camps = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM camp_volunteers v WHERE v.camp_id = c.id) AS volunteers,
    (SELECT COUNT(*) FROM camp_volunteers v WHERE v.camp_id = c.id AND v.donor_id = $donor_id) AS joined
    FROM camps c WHERE c.camp_date >= CURDATE() ORDER BY c.camp_date ASC");
?>
<h2 class="section-title">Welcome, <span class="accent"><?php echo esc($donor['full_name']); ?></span></h2>
<?php if ($msg): ?><div class="alert alert-info"><?php echo esc($msg); ?></div><?php endif; ?>

<div class="eligibility <?php echo $eligible ? 'ok' : 'wait'; ?>">
    <?php if ($eligible): ?>
        <h3>✅ You are eligible to donate!</h3>
        <p>Your blood can save up to 3 lives today.</p>
    <?php else: ?>
        <h3>⏳ Next eligible date: <?php echo esc($next_date); ?></h3>
        <p><?php echo 90 - $days; ?> day(s) remaining of the 90-day recovery gap.</p>
    <?php endif; ?>
</div>

<div class="stats">
    <div class="stat-card"><div class="num"><?php echo $badge; ?></div><div class="label">Your Badge</div></div>
    <div class="stat-card blue"><div class="num"><?php echo (int)$donor['total_donations']; ?></div><div class="label">Total Donations</div></div>
    <div class="stat-card"><div class="num"><?php echo $donor['is_available'] ? '🟢 On' : '🔴 Off'; ?></div><div class="label">Availability <a href="?toggle=1" class="link">(toggle)</a></div></div>
    <div class="stat-card blue"><div class="num"><?php echo esc($donor['blood_group']); ?></div><div class="label">Blood Group</div></div>
</div>

<?php if ($matches->num_rows > 0): ?>
<h2 class="section-title">🚨 Requests matching <span class="accent">you</span></h2>
<div class="grid" style="margin-bottom:24px">
    <?php while ($r = $matches->fetch_assoc()): ?>
    <div class="card">
        <h3><?php echo esc($r['patient_name']); ?></h3>
        <span class="badge badge-group"><?php echo esc($r['blood_group']); ?></span>
        <span class="badge badge-<?php echo strtolower($r['urgency']); ?>"><?php echo esc($r['urgency']); ?></span>
        <p class="meta mt">🏥 <?php echo esc($r['hospital']); ?> — <?php echo esc($r['city']); ?></p>
        <p class="meta">📞 <?php echo esc($r['contact_phone']); ?></p>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<div class="form-card" style="margin-bottom:36px">
    <h2>Log a Donation</h2>
    <p class="sub">Record a donation you made (camp, hospital, drive).</p>
    <form method="POST">
        <div class="form-row">
            <div class="form-group" style="margin:0"><label>Date</label><input type="date" name="donation_date" max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required></div>
            <div class="form-group" style="margin:0"><label>Location</label><input type="text" name="location" placeholder="e.g. City Blood Camp" required></div>
        </div>
        <button type="submit" name="log_donation" class="btn btn-primary mt" style="width:100%">Log Donation</button>
    </form>
</div>

<h2 class="section-title" id="camps">Upcoming <span class="accent">Blood Camps</span></h2>
<div class="grid" style="margin-bottom:30px">
    <?php while ($c = $camps->fetch_assoc()): ?>
    <div class="card">
        <h3><?php echo esc($c['title']); ?></h3>
        <p class="meta">📍 <?php echo esc($c['venue']); ?>, <?php echo esc($c['city']); ?></p>
        <p class="meta">📅 <?php echo esc($c['camp_date']); ?> at <?php echo esc(substr($c['start_time'],0,5)); ?></p>
        <p class="meta">👥 <?php echo (int)$c['volunteers']; ?> volunteer(s) registered</p>
        <div class="mt">
            <?php if ($c['joined']): ?>
                <span class="badge badge-green">Registered ✓</span>
            <?php else: ?>
                <a href="?volunteer=<?php echo (int)$c['id']; ?>" class="btn btn-blue btn-sm">Volunteer</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<h2 class="section-title">My Donation <span class="accent">History</span></h2>
<div class="table-wrap">
<table>
    <tr><th>Date</th><th>Location</th></tr>
    <?php if ($history->num_rows === 0): ?>
        <tr><td colspan="2" class="center muted">No donations logged yet.</td></tr>
    <?php endif; ?>
    <?php while ($d = $history->fetch_assoc()): ?>
        <tr><td><?php echo esc($d['donation_date']); ?></td><td><?php echo esc($d['location']); ?></td></tr>
    <?php endwhile; ?>
</table>
</div>

<?php require_once 'includes/footer.php'; ?>
