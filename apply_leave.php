<?php
require 'db.php';
include 'includes/header.php';
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $conn->real_escape_string($_POST['applicant_type']);
    $name = $conn->real_escape_string($_POST['applicant_name']);
    $reason = $conn->real_escape_string($_POST['reason']);
    $start = $conn->real_escape_string($_POST['start_date']);
    $end = $conn->real_escape_string($_POST['end_date']);
    
    if ($conn->query("INSERT INTO leaves (applicant_type, applicant_name, reason, start_date, end_date) VALUES ('$type', '$name', '$reason', '$start', '$end')")) {
        $msg = "<div class='alert alert-success mt-3 shadow-sm border-start border-success border-4'><i class='bi bi-check-circle'></i> Leave application submitted successfully. The administration will review it.</div>";
    } else {
        $msg = "<div class='alert alert-danger mt-3'><i class='bi bi-exclamation-triangle'></i> Error submitting leave application.</div>";
    }
}
?>

<div class="row justify-content-center pt-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 border-top border-warning border-4">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-envelope-paper text-warning"></i> Apply for Leave</h4>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Please fill out the form below to submit a leave request. This can be used by both Teachers and Students.</p>
                <?= $msg ?>
                <form method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold">I am a:</label>
                            <select name="applicant_type" class="form-select form-select-lg" required>
                                <option value="Student">Student</option>
                                <option value="Teacher">Teacher</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold">Full Name</label>
                            <input type="text" name="applicant_name" class="form-control form-control-lg" required placeholder="Enter your registered name">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Reason for Leave</label>
                        <textarea name="reason" class="form-control form-control-lg" rows="3" required placeholder="Describe your necessity here..."></textarea>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold">Start Date</label>
                            <input type="date" name="start_date" class="form-control form-control-lg" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold">End Date</label>
                            <input type="date" name="end_date" class="form-control form-control-lg" required min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark shadow-sm">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
