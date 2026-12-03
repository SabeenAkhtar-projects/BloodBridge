<?php
$page_title = 'Request Blood';
require_once 'includes/header.php';

$groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient  = trim($_POST['patient_name'] ?? '');
    $group    = $_POST['blood_group'] ?? '';
    $units    = (int)($_POST['units_needed'] ?? 0);
    $hospital = trim($_POST['hospital'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $phone    = trim($_POST['contact_phone'] ?? '');
    $urgency  = $_POST['urgency'] ?? 'Normal';
    $needed   = $_POST['needed_by'] ?? '';
    $notes    = trim($_POST['notes'] ?? '');

    if (!$patient || !$group || $units < 1 || !$hospital || !$city || !$phone || !$needed) {
        $error = 'Please fill in all required fields.';
    } elseif (!in_array($group, $groups)) {
        $error = 'Invalid blood group.';
    } else {
        $stmt = $conn->prepare("INSERT INTO blood_requests (patient_name, blood_group, units_needed, hospital, city, contact_phone, urgency, needed_by, notes) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssissssss", $patient, $group, $units, $hospital, $city, $phone, $urgency, $needed, $notes);
        if ($stmt->execute()) {
            // Find matching available donors for instant on-page alert
            $m = $conn->prepare("SELECT COUNT(*) c FROM donors WHERE blood_group = ? AND city LIKE ? AND is_available = 1");
            $like = "%$city%";
            $m->bind_param("ss", $group, $like);
            $m->execute();
            $matched = $m->get_result()->fetch_assoc()['c'];
            $success = "Request posted successfully! <strong>$matched</strong> matching donor(s) found in $city.";
        } else {
            $error = 'Could not post request. Please try again.';
        }
    }
}

$requests = $conn->query("SELECT * FROM blood_requests WHERE status='Open' ORDER BY FIELD(urgency,'Critical','Urgent','Normal'), created_at DESC");
?>
<h2 class="section-title">🆘 Request <span class="accent">Blood</span></h2>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo esc($error); ?></div><?php endif; ?>

<div class="form-card" style="margin-bottom:36px">
    <h2>Post a Blood Request</h2>
    <p class="sub">Requests appear publicly so donors can reach you.</p>
    <form method="POST">
        <div class="form-row">
            <div class="form-group"><label>Patient Name *</label><input type="text" name="patient_name" required></div>
            <div class="form-group">
                <label>Blood Group *</label>
                <select name="blood_group" required><option value="">Select</option>
                <?php foreach ($groups as $g): ?><option><?php echo $g; ?></option><?php endforeach; ?></select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Units Needed *</label><input type="number" name="units_needed" min="1" required></div>
            <div class="form-group">
                <label>Urgency</label>
                <select name="urgency"><option>Normal</option><option>Urgent</option><option>Critical</option></select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Hospital *</label><input type="text" name="hospital" required></div>
            <div class="form-group"><label>City *</label><input type="text" name="city" required></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Contact Phone *</label><input type="text" name="contact_phone" required></div>
            <div class="form-group"><label>Needed By *</label><input type="date" name="needed_by" min="<?php echo date('Y-m-d'); ?>" required></div>
        </div>
        <div class="form-group"><label>Notes (optional)</label><textarea name="notes" rows="2"></textarea></div>
        <button type="submit" class="btn btn-primary" style="width:100%">Post Request</button>
    </form>
</div>

<h2 class="section-title">Open <span class="accent">Requests</span></h2>
<div class="grid">
    <?php while ($r = $requests->fetch_assoc()): ?>
    <div class="card">
        <h3><?php echo esc($r['patient_name']); ?></h3>
        <span class="badge badge-group"><?php echo esc($r['blood_group']); ?></span>
        <span class="badge badge-<?php echo strtolower($r['urgency']); ?>"><?php echo esc($r['urgency']); ?></span>
        <p class="meta mt">🏥 <?php echo esc($r['hospital']); ?> — <?php echo esc($r['city']); ?></p>
        <p class="meta">🧪 <?php echo (int)$r['units_needed']; ?> unit(s) · needed by <?php echo esc($r['needed_by']); ?></p>
        <p class="meta">📞 <?php echo esc($r['contact_phone']); ?></p>
        <?php if ($r['notes']): ?><p class="meta">📝 <?php echo esc($r['notes']); ?></p><?php endif; ?>
    </div>
    <?php endwhile; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
