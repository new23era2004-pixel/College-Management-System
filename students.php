<?php
require 'db.php';
include 'includes/header.php';

// Add Student
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $roll_no = $conn->real_escape_string($_POST['roll_no']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $course_id = (int)$_POST['course_id'];
    $conn->query("INSERT INTO students (roll_no, name, email, course_id) VALUES ('$roll_no', '$name', '$email', $course_id)");
}

// Delete Student
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: students.php");
    exit;
}

$students = $conn->query("SELECT s.*, c.course_name FROM students s JOIN courses c ON s.course_id = c.id ORDER BY s.id DESC");
$courses = $conn->query("SELECT * FROM courses");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800"><i class="bi bi-people text-primary"></i> Manage Students</h2>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
        <i class="bi bi-plus-lg"></i> Add New Student
    </button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['roll_no']) ?></span></td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                        <td><span class="badge bg-info bg-opacity-75 text-dark"><?= htmlspecialchars($row['course_name']) ?></span></td>
                        <td><a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="text-decoration-none"><?= htmlspecialchars($row['email']) ?></a></td>
                        <td>
                            <a href="students.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($students->num_rows == 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-emoji-frown fs-1 d-block mb-3"></i>No students registered yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary"></i> Add Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Roll Number</label>
                        <input type="text" name="roll_no" class="form-control" required placeholder="e.g. CS2023001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Jane Smith">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="e.g. jane@college.edu">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Course</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">Select a Course</option>
                            <?php while($c = $courses->fetch_assoc()): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_student" class="btn btn-primary">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
