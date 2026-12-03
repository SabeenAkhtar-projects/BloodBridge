<?php
$page_title = 'Blood Camps';
require_once 'includes/header.php';

$camps = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM camp_volunteers v WHERE v.camp_id = c.id) AS volunteers FROM camps c WHERE c.camp_date >= CURDATE() ORDER BY c.camp_date ASC");
?>
<h2 class="section-title">🏕️ Upcoming <span class="accent">Blood Camps</span></h2>
<p class="muted" style="margin-bottom:20px">Register as a donor and volunteer from your dashboard.</p>
<div class="grid">
    <?php if ($camps->num_rows === 0): ?>
        <div class="alert alert-info">No upcoming camps right now. Check back soon!</div>
    <?php endif; ?>
    <?php while ($c = $camps->fetch_assoc()): ?>
    <div class="card">
        <h3><?php echo esc($c['title']); ?></h3>
        <span class="badge badge-blue"><?php echo (int)$c['volunteers']; ?> volunteers</span>
        <p class="meta mt">📍 <?php echo esc($c['venue']); ?>, <?php echo esc($c['city']); ?></p>
        <p class="meta">📅 <?php echo esc($c['camp_date']); ?> at <?php echo esc(substr($c['start_time'],0,5)); ?></p>
        <p class="meta">👤 Organizer: <?php echo esc($c['organizer']); ?></p>
        <p class="meta">📞 <?php echo esc($c['contact_phone']); ?></p>
        <?php if (!is_logged_in()): ?>
            <a href="register.php" class="btn btn-primary btn-sm mt">Join to Volunteer</a>
        <?php endif; ?>
    </div>
    <?php endwhile; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
