<?php
require 'db.php';
include 'includes/header.php';

// Handle Add Course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $course_name = $conn->real_escape_string($_POST['course_name']);
    $duration = $conn->real_escape_string($_POST['duration']);
    $conn->query("INSERT INTO courses (course_name, duration) VALUES ('$course_name', '$duration')");
}

// Handle Delete Course
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM courses WHERE id=$id");
    header("Location: courses.php");
    exit;
}

$courses = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800"><i class="bi bi-book text-info"></i> Manage Courses</h2>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="bi bi-plus-lg"></i> Add New Course
    </button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>Added On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $courses->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['course_name']) ?></td>
                        <td><span class="badge bg-info bg-opacity-75 text-dark"><?= htmlspecialchars($row['duration']) ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <a href="courses.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure? This will also delete all students under this course.')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($courses->num_rows == 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-emoji-frown fs-1 d-block mb-3"></i>No courses registered yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary"></i> Add Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Course Name</label>
                        <input type="text" name="course_name" class="form-control" required placeholder="e.g. Bachelor of Technology">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Duration</label>
                        <input type="text" name="duration" class="form-control" required placeholder="e.g. 4 Years">
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_course" class="btn btn-primary">Save Course</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
