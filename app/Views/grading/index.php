<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Grading &amp; Results</h2>
        <p class="text-muted mb-0">Record subject marks and generate student result cards.</p>
    </div>
    <a href="<?= base_url('grading/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Record Marks
    </a>
</div>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= base_url('grading') ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-medium">Student</label>
                <select name="student_id" class="form-select">
                    <option value="">All Students</option>
                    <?php foreach ($students as $st): ?>
                        <option value="<?= $st['id'] ?>" <?= (int) ($filters['student_id'] ?? 0) === (int) $st['id'] ? 'selected' : '' ?>>
                            <?= esc($st['roll_no'] . ' - ' . $st['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Subject</label>
                <select name="subject_id" class="form-select">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $sub): ?>
                        <option value="<?= $sub['id'] ?>" <?= (int) ($filters['subject_id'] ?? 0) === (int) $sub['id'] ? 'selected' : '' ?>>
                            <?= esc($sub['subject_code'] . ' - ' . $sub['subject_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Session</label>
                <select name="session_id" class="form-select">
                    <option value="">All Sessions</option>
                    <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= (int) ($filters['session_id'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>>
                            <?= esc($s['session_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="<?= base_url('grading') ?>" class="btn btn-outline-secondary" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Grades Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Session / Exam</th>
                    <th>Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No grade records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($records as $row): ?>
                        <tr>
                            <td>
                                <a href="<?= base_url('grading/transcript/' . $row['student_id']) ?>" class="fw-semibold text-decoration-none">
                                    <?= esc($row['student_name']) ?>
                                </a>
                                <div class="small text-muted"><?= esc($row['roll_no']) ?></div>
                            </td>
                            <td>
                                <span class="fw-medium"><?= esc($row['subject_code']) ?></span>
                                <div class="small text-muted"><?= esc($row['subject_name']) ?></div>
                            </td>
                            <td>
                                <div><?= esc($row['session_name']) ?></div>
                                <div class="small text-muted"><?= esc($row['exam_type']) ?></div>
                            </td>
                            <td><?= esc($row['obtained_marks'] . ' / ' . $row['total_marks']) ?></td>
                            <td><?= esc($row['percentage']) ?>%</td>
                            <td>
                                <span class="badge <?= $row['grade'] === 'F' ? 'text-bg-danger' : 'text-bg-primary' ?>">
                                    <?= esc($row['grade']) ?>
                                </span>
                                <div class="small text-muted"><?= esc($row['remarks']) ?></div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= base_url('grading/transcript/' . $row['student_id']) ?>" class="btn btn-sm btn-outline-success" title="Result Card">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </a>
                                    <a href="<?= base_url('grading/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('grading/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Delete this grade entry?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
