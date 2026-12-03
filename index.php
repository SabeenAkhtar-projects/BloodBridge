<?php
$page_title = 'Home';
require_once 'includes/header.php';

$groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];

// Live stats
$donors  = $conn->query("SELECT COUNT(*) c FROM donors")->fetch_assoc()['c'];
$units   = $conn->query("SELECT COALESCE(SUM(total_donations),0) c FROM donors")->fetch_assoc()['c'];
$open    = $conn->query("SELECT COUNT(*) c FROM blood_requests WHERE status='Open'")->fetch_assoc()['c'];
$cities  = $conn->query("SELECT COUNT(DISTINCT city) c FROM donors")->fetch_assoc()['c'];

// Latest urgent/critical open requests
$urgent = $conn->query("SELECT * FROM blood_requests WHERE status='Open' AND urgency IN ('Urgent','Critical') ORDER BY created_at DESC LIMIT 3");
?>
<section class="hero">
    <div>
        <span class="hero-badge"><span class="dot"></span> LIVE DONOR NETWORK</span>
        <h1>Donate blood,<br><span class="accent">save a life today.</span></h1>
        <p>BloodBridge connects blood donors with patients in need — search by blood group and city, post emergency requests, and track your donation journey.</p>
        <form class="hero-search" method="GET" action="search.php">
            <select name="blood_group" aria-label="Blood group">
                <option value="">Any group</option>
                <?php foreach ($groups as $g): ?><option value="<?php echo $g; ?>"><?php echo $g; ?></option><?php endforeach; ?>
            </select>
            <input type="text" name="city" placeholder="Enter your city — e.g. Lahore" aria-label="City">
            <button type="submit" class="btn btn-primary">Find Donors</button>
        </form>
        <p class="hero-alt">Are you a donor? <a href="register.php">Join the network →</a></p>
    </div>
    <div class="hero-visual">
        <div class="hero-drop">🩸</div>
        <div class="hero-chip c1"><span class="big"><?php echo $donors; ?></span><small>Registered donors</small></div>
        <div class="hero-chip c2"><span class="big"><?php echo $units; ?></span><small>Donations logged</small></div>
    </div>
</section>

<div class="stats">
    <div class="stat-card"><div class="icon">👥</div><div class="num"><?php echo $donors; ?></div><div class="label">Registered Donors</div></div>
    <div class="stat-card blue"><div class="icon">💉</div><div class="num"><?php echo $units; ?></div><div class="label">Donations Logged</div></div>
    <div class="stat-card"><div class="icon">🆘</div><div class="num"><?php echo $open; ?></div><div class="label">Open Requests</div></div>
    <div class="stat-card blue"><div class="icon">📍</div><div class="num"><?php echo $cities; ?></div><div class="label">Cities Covered</div></div>
</div>

<?php if ($urgent->num_rows > 0): ?>
<div class="section-head">
    <div class="kicker">Urgent</div>
    <h2 class="section-title">Patients who need <span class="accent">you</span></h2>
    <p>These requests are marked urgent or critical. If your blood group matches, please reach out right away.</p>
</div>
<div class="grid">
    <?php while ($r = $urgent->fetch_assoc()): ?>
    <div class="card">
        <h3><?php echo esc($r['patient_name']); ?></h3>
        <span class="badge badge-group"><?php echo esc($r['blood_group']); ?></span>
        <span class="badge badge-<?php echo strtolower($r['urgency']); ?>"><?php echo esc($r['urgency']); ?></span>
        <p class="meta mt">🏥 <?php echo esc($r['hospital']); ?> — <?php echo esc($r['city']); ?></p>
        <p class="meta">🧪 <?php echo (int)$r['units_needed']; ?> unit(s) needed by <?php echo esc($r['needed_by']); ?></p>
        <p class="meta">📞 <?php echo esc($r['contact_phone']); ?></p>
    </div>
    <?php endwhile; ?>
</div>
<div class="center mt"><a href="request-blood.php" class="btn btn-outline">View All Requests</a></div>
<?php endif; ?>

<div class="section-head" style="margin-top:56px">
    <div class="kicker">How it works</div>
    <h2 class="section-title">Three steps to <span class="accent">become a hero</span></h2>
</div>
<div class="grid">
    <div class="card"><div class="step-num">1</div><h3>Register</h3><p class="meta">Sign up as a donor with your blood group, city and contact details. It takes two minutes.</p></div>
    <div class="card"><div class="step-num">2</div><h3>Get matched</h3><p class="meta">Patients search donors by blood group and city, and reach out to you directly when it matters.</p></div>
    <div class="card"><div class="step-num">3</div><h3>Donate &amp; track</h3><p class="meta">Log every donation, earn badges, and watch your life-saving impact grow over time.</p></div>
</div>

<div class="cta-band">
    <h2>Your blood can save up to 3 lives</h2>
    <p>Every two seconds, someone needs blood. Join BloodBridge today and be the reason someone's heart keeps beating.</p>
    <a href="register.php" class="btn">Become a Donor</a>
</div>

<?php require_once 'includes/footer.php'; ?>
