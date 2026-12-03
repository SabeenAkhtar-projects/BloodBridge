<?php
$page_title = 'Login';
require_once 'includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    // Try donor login first
    $stmt = $conn->prepare("SELECT id, full_name, password FROM donors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $d = $res->fetch_assoc();
        if (password_verify($pass, $d['password'])) {
            $_SESSION['donor_id'] = $d['id'];
            $_SESSION['donor_name'] = $d['full_name'];
            header("Location: dashboard.php");
            exit;
        }
        $error = 'Incorrect password.';
    } else {
        // Try admin login
        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1 && password_verify($pass, $res->fetch_assoc()['password'])) {
            $_SESSION['admin_id'] = 1;
            header("Location: admin.php");
            exit;
        }
        $error = 'No account found with this email.';
    }
}
?>
<div class="form-card">
    <h2>Welcome back 👋</h2>
    <p class="sub">Login to your donor account (admins use the same form).</p>
    <?php if ($error): ?><div class="alert alert-error"><?php echo esc($error); ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Login</button>
        <p class="center muted mt">New here? <a href="register.php" class="link">Become a donor</a></p>
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>
