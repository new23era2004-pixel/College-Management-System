<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

require 'db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);
    
    $result = $conn->query("SELECT id FROM admins WHERE username='$username' AND password='$password'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['admin_id'] = $row['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
include 'includes/header.php';
?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-4 shadow-sm border-0 border-top border-primary border-4">
            <h3 class="text-center mb-4"><i class="bi bi-shield-lock text-primary"></i> Admin Login</h3>
            <?php if($error): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= $error ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg" required placeholder="admin">
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" required placeholder="admin123">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm">Secure Login</button>
            </form>
            <div class="text-center mt-4">
                <p class="text-muted small">Need leave? <a href="apply_leave.php" class="text-decoration-none fw-bold">Apply here</a></p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
