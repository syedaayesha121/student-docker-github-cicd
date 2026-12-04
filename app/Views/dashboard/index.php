<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Welcome, <?= esc(session()->get('adminName') ?? 'Admin') ?></h2>
        <p class="text-muted mb-0">
            Active Academic Session:
            <?php if ($activeSession): ?>
                <span class="badge text-bg-success"><?= esc($activeSession['session_name']) ?></span>
            <?php else: ?>
                <span class="badge text-bg-warning">None Selected</span>
            <?php endif; ?>
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('students/create') ?>" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Add Student
        </a>
        <a href="<?= base_url('grading/create') ?>" class="btn btn-outline-primary">
            <i class="bi bi-plus-circle me-1"></i> Record Marks
        </a>
    </div>
</div>

<!-- Summary Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-medium">Total Students</div>
                <div class="h3 fw-bold mb-0 mt-1"><?= esc((string) $totalStudents) ?></div>
                <small class="text-success"><?= esc((string) $activeStudents) ?> active</small>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-medium">Classes / Cohorts</div>
                <div class="h3 fw-bold mb-0 mt-1"><?= esc((string) $totalClasses) ?></div>
                <small class="text-muted">Registered groups</small>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-building"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-medium">Subjects</div>
                <div class="h3 fw-bold mb-0 mt-1"><?= esc((string) $totalSubjects) ?></div>
                <small class="text-muted">Active curriculum</small>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-book-half"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="text-muted small fw-medium">Grade Entries</div>
                <div class="h3 fw-bold mb-0 mt-1"><?= esc((string) $totalGrades) ?></div>
                <small class="text-muted"><?= esc((string) $totalSessions) ?> sessions</small>
            </div>
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-award-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Records -->
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-lines-fill me-2 text-primary"></i>Recently Enrolled Students</span>
                <a href="<?= base_url('students') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentStudents)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No students enrolled yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentStudents as $student): ?>
                                <tr>
                                    <td><span class="fw-medium"><?= esc($student['roll_no']) ?></span></td>
                                    <td>
                                        <a href="<?= base_url('students/' . $student['id']) ?>" class="text-decoration-none fw-medium">
                                            <?= esc($student['name']) ?>
                                        </a>
                                    </td>
                                    <td><?= esc($student['class_name'] . ($student['section'] ? ' - ' . $student['section'] : '')) ?></td>
                                    <td>
                                        <span class="badge <?= $student['status'] === 'Active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                            <?= esc($student['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard2-data-fill me-2 text-success"></i>Recent Grade Entries</span>
                <a href="<?= base_url('grading') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentGrades)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No grades recorded yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentGrades as $row): ?>
                                <tr>
                                    <td><?= esc($row['student_name']) ?></td>
                                    <td><?= esc($row['subject_code']) ?></td>
                                    <td><?= esc($row['obtained_marks'] . ' / ' . $row['total_marks']) ?></td>
                                    <td>
                                        <span class="badge <?= $row['grade'] === 'F' ? 'text-bg-danger' : 'text-bg-primary' ?>">
                                            <?= esc($row['grade']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
