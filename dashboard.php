<?php
require 'db.php';
include 'includes/header.php';

// Fetch quick stats
$students_count = $conn->query("SELECT COUNT(id) AS count FROM students")->fetch_assoc()['count'];
$teachers_count = $conn->query("SELECT COUNT(id) AS count FROM teachers")->fetch_assoc()['count'];
$courses_count = $conn->query("SELECT COUNT(id) AS count FROM courses")->fetch_assoc()['count'];
$pending_leaves = $conn->query("SELECT COUNT(id) AS count FROM leaves WHERE status='Pending'")->fetch_assoc()['count'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800">Overview Dashboard</h2>
</div>

<div class="row g-4">
    <!-- Students Card -->
    <div class="col-xl-3 col-md-6 border-0">
        <div class="card border-start border-primary border-4 shadow-sm h-100">
            <div class="card-body py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Students</div>
                        <div class="h3 mb-0 fw-bold text-dark"><?= $students_count ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teachers Card -->
    <div class="col-xl-3 col-md-6 border-0">
        <div class="card border-start border-success border-4 shadow-sm h-100">
            <div class="card-body py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Teachers</div>
                        <div class="h3 mb-0 fw-bold text-dark"><?= $teachers_count ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-person-badge fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Card -->
    <div class="col-xl-3 col-md-6 border-0">
        <div class="card border-start border-info border-4 shadow-sm h-100">
            <div class="card-body py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Courses</div>
                        <div class="h3 mb-0 fw-bold text-dark"><?= $courses_count ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-book fs-1 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaves Card -->
    <div class="col-xl-3 col-md-6 border-0">
        <div class="card border-start border-warning border-4 shadow-sm h-100">
            <div class="card-body py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Leaves</div>
                        <div class="h3 mb-0 fw-bold text-dark"><?= $pending_leaves ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-envelope-paper fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h6 class="m-0 fw-bold text-dark"><i class="bi bi-info-circle text-primary"></i> System Overview</h6>
            </div>
            <div class="card-body pt-0">
                <p class="text-muted">Welcome to the College Management System. Use the navigation panel on the left to manage student records, teacher details, available courses, and handle leave applications effectively.</p>
                <div class="alert alert-primary bg-light border-0 border-start border-primary border-4 shadow-sm mt-4">
                    <h5 class="alert-heading fw-bold"><i class="bi bi-lightbulb"></i> Quick Tip</h5>
                    <p class="mb-0">Ensure you register <strong>courses</strong> before attempting to add students, as each student must be linked to a concrete course.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
