<?php
require 'db.php';
include 'includes/header.php';

// Handle Accept/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    if (in_array($action, ['Approved', 'Rejected'])) {
        $conn->query("UPDATE leaves SET status='$action' WHERE id=$id");
    }
    header("Location: leaves.php");
    exit;
}

$leaves = $conn->query("SELECT * FROM leaves ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800"><i class="bi bi-envelope-paper text-warning"></i> Leave Applications</h2>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Type & Name</th>
                        <th style="width: 35%;">Reason</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $leaves->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['applicant_name']) ?></div>
                            <small class="text-muted"><span class="badge <?= $row['applicant_type'] == 'Teacher' ? 'bg-success' : 'bg-primary' ?> bg-opacity-75 text-white"><?= $row['applicant_type'] ?></span></small>
                        </td>
                        <td class="text-muted small"><?= nl2br(htmlspecialchars($row['reason'])) ?></td>
                        <td>
                            <div class="small fw-semibold text-dark"><i class="bi bi-calendar-event text-primary opacity-75"></i> <?= date('d M Y', strtotime($row['start_date'])) ?></div>
                            <div class="small text-muted ps-3 border-start ms-2 border-2 border-primary border-opacity-25 my-1">to</div>
                            <div class="small fw-semibold text-dark"><i class="bi bi-calendar-check text-success opacity-75"></i> <?= date('d M Y', strtotime($row['end_date'])) ?></div>
                        </td>
                        <td>
                            <?php if($row['status'] == 'Pending'): ?>
                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2"><i class="bi bi-hourglass-split"></i> Pending</span>
                            <?php elseif($row['status'] == 'Approved'): ?>
                                <span class="badge rounded-pill bg-success px-3 py-2"><i class="bi bi-check-circle"></i> Approved</span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-danger px-3 py-2"><i class="bi bi-x-circle"></i> Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 'Pending'): ?>
                            <a href="leaves.php?action=Approved&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success shadow-sm mb-1" title="Approve"><i class="bi bi-check-lg"></i> Approve</a>
                            <a href="leaves.php?action=Rejected&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger shadow-sm mb-1" title="Reject"><i class="bi bi-x-lg"></i> Reject</a>
                            <?php else: ?>
                            <button class="btn btn-sm btn-light border disabled text-muted"><i class="bi bi-check2-all"></i> Processed</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($leaves->num_rows == 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-emoji-smile fs-1 d-block mb-3"></i>No leave applications to review.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
