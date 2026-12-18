<?php
// AJAX mode: JavaScript fetch() se sirf results wala hissa mangta hai,
// poora page reload nahi hota. Isi ko asynchronous communication kehte hain.
$ajax = isset($_GET['ajax']);

if ($ajax) {
    require_once 'includes/config.php'; // sirf database connection — header/footer nahi
} else {
    $page_title = 'Find Donors';
    require_once 'includes/header.php';
}

$groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
$results = null;
$bg = $_GET['blood_group'] ?? '';
$city = trim($_GET['city'] ?? '');

// AJAX me hamesha search chalti hai (filters khali hon to saare donors)
if ($ajax || $bg || $city) {
    $sql = "SELECT full_name, phone, blood_group, city, last_donation_date, total_donations FROM donors WHERE is_available = 1";
    $params = []; $types = '';
    if ($bg && in_array($bg, $groups)) { $sql .= " AND blood_group = ?"; $params[] = $bg; $types .= 's'; }
    if ($city) { $sql .= " AND city LIKE ?"; $params[] = "%$city%"; $types .= 's'; }
    $sql .= " ORDER BY last_donation_date ASC, total_donations DESC";
    $stmt = $conn->prepare($sql);
    if ($params) {
        // bind_param requires references — unpacking a plain array breaks the query
        $refs = [];
        foreach ($params as $k => $v) { $refs[$k] = &$params[$k]; }
        $stmt->bind_param($types, ...$refs);
    }
    $stmt->execute();
    $results = $stmt->get_result();
}
?>
<?php if (!$ajax): ?>
<h2 class="section-title">🔍 Find <span class="accent">Donors</span></h2>
<div class="card" style="margin-bottom:24px">
    <form method="GET" id="searchForm" class="form-row" style="grid-template-columns:1fr 1fr auto; align-items:end">
        <div class="form-group" style="margin:0">
            <label>Blood Group</label>
            <select name="blood_group" id="bloodGroupSelect">
                <option value="">Any</option>
                <?php foreach ($groups as $g): ?>
                    <option <?php echo $bg === $g ? 'selected' : ''; ?>><?php echo $g; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin:0">
            <label>City</label>
            <input type="text" name="city" id="cityInput" placeholder="e.g. Lahore" value="<?php echo esc($city); ?>" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    <p class="muted" style="margin-top:10px">⚡ Live search (jQuery AJAX) — results update instantly without reloading the page.</p>
</div>

<div id="searchResults">
<?php endif; ?>

<?php if ($results !== null): ?>
    <?php if ($results->num_rows > 0): ?>
        <p class="muted" style="margin-bottom:14px"><?php echo $results->num_rows; ?> donor(s) found — sorted with longest-waiting donors first.</p>
        <div class="grid">
            <?php while ($d = $results->fetch_assoc()):
                $eligible = is_eligible($d['last_donation_date']);
            ?>
            <div class="card">
                <span class="donor-name"><?php echo esc($d['full_name']); ?></span>
                <span class="badge badge-group"><?php echo esc($d['blood_group']); ?></span>
                <?php if ($eligible): ?>
                    <span class="badge badge-green">Eligible now</span>
                <?php else: ?>
                    <span class="badge badge-grey">Donated recently</span>
                <?php endif; ?>
                <p class="meta mt">📍 <?php echo esc($d['city']); ?></p>
                <p class="meta">📞 <?php echo esc($d['phone']); ?></p>
                <p class="meta">🩸 <?php echo (int)$d['total_donations']; ?> donations logged</p>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No donors found for this search. Try a nearby city or post a <a href="request-blood.php" class="link">blood request</a>.</div>
    <?php endif; ?>
<?php endif; ?>

<?php if (!$ajax): ?>
</div>

<?php require_once 'includes/footer.php'; ?>
<?php endif; ?>
