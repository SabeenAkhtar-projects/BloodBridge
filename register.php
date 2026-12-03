<?php
$page_title = 'Become a Donor';
require_once 'includes/header.php';

$groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['full_name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $phone  = trim($_POST['phone'] ?? '');
    $group  = $_POST['blood_group'] ?? '';
    $city   = trim($_POST['city'] ?? '');
    $age    = (int)($_POST['age'] ?? 0);
    $weight = (float)($_POST['weight'] ?? 0);
    $gender = $_POST['gender'] ?? '';

    if (!$name || !$email || !$pass || !$phone || !$group || !$city || !$gender) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($age < 18 || $age > 65) {
        $error = 'Donors must be between 18 and 65 years old.';
    } elseif ($weight < 50) {
        $error = 'Donors must weigh at least 50 kg.';
    } elseif (!in_array($group, $groups)) {
        $error = 'Invalid blood group selected.';
    } else {
        $chk = $conn->prepare("SELECT id FROM donors WHERE email = ?");
        $chk->bind_param("s", $email);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'This email is already registered. Please login instead.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO donors (full_name, email, password, phone, blood_group, city, age, weight, gender) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssssis", $name, $email, $hash, $phone, $group, $city, $age, $weight, $gender);
            if ($stmt->execute()) {
                $_SESSION['donor_id'] = $stmt->insert_id;
                $_SESSION['donor_name'] = $name;
                header("Location: dashboard.php");
                exit;
            }
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<div class="form-card">
    <h2>🩸 Become a Blood Donor</h2>
    <p class="sub">Join the network — it takes 2 minutes.</p>
    <?php if ($error): ?><div class="alert alert-error"><?php echo esc($error); ?></div><?php endif; ?>
    <form method="POST" id="registerForm" novalidate>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required value="<?php echo esc($_POST['full_name'] ?? ''); ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="email" required value="<?php echo esc($_POST['email'] ?? ''); ?>">
                <div class="form-error" id="emailError">Enter a valid email address.</div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" required minlength="6">
                <div class="form-error" id="passError">Password must be at least 6 characters.</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" required value="<?php echo esc($_POST['phone'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select</option>
                    <option>Male</option><option>Female</option><option>Other</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Blood Group</label>
                <select name="blood_group" required>
                    <option value="">Select</option>
                    <?php foreach ($groups as $g): ?><option><?php echo $g; ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" required value="<?php echo esc($_POST['city'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" id="age" min="18" max="65" required value="<?php echo esc($_POST['age'] ?? ''); ?>">
                <div class="form-error" id="ageError">Must be 18–65 years.</div>
            </div>
            <div class="form-group">
                <label>Weight (kg)</label>
                <input type="number" name="weight" id="weight" step="0.1" min="50" required value="<?php echo esc($_POST['weight'] ?? ''); ?>">
                <div class="form-error" id="weightError">Must be at least 50 kg.</div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Register as Donor</button>
        <p class="center muted mt">Already registered? <a href="login.php" class="link">Login here</a></p>
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>
