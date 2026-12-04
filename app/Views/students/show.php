<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><?= esc($student['name']) ?></h2>
        <p class="text-muted mb-0">Roll No: <strong><?= esc($student['roll_no']) ?></strong></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('grading/transcript/' . $student['id']) ?>" class="btn btn-success">
            <i class="bi bi-file-earmark-text me-1"></i> Result Card
        </a>
        <a href="<?= base_url('students/edit/' . $student['id']) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="<?= base_url('students') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Student Information</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge <?= $student['status'] === 'Active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                            <?= esc($student['status']) ?>
                        </span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Class</dt>
                    <dd class="col-sm-8"><?= esc($student['class_name'] . ($student['section'] ? ' - ' . $student['section'] : '')) ?></dd>

                    <dt class="col-sm-4 text-muted">Session</dt>
                    <dd class="col-sm-8"><?= esc($student['session_name']) ?></dd>

                    <dt class="col-sm-4 text-muted">Email</dt>
                    <dd class="col-sm-8"><?= esc($student['email']) ?></dd>

                    <dt class="col-sm-4 text-muted">Phone</dt>
                    <dd class="col-sm-8"><?= esc($student['phone'] ?: '—') ?></dd>

                    <dt class="col-sm-4 text-muted">Gender</dt>
                    <dd class="col-sm-8"><?= esc($student['gender']) ?></dd>

                    <dt class="col-sm-4 text-muted">Date of Birth</dt>
                    <dd class="col-sm-8"><?= esc($student['date_of_birth'] ?: '—') ?></dd>

                    <dt class="col-sm-4 text-muted">Address</dt>
                    <dd class="col-sm-8 mb-0"><?= esc($student['address'] ?: '—') ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Academic Grades</span>
                <a href="<?= base_url('grading/create') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Grade
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Exam</th>
                            <th>Marks</th>
                            <th>%</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($grades)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No grades recorded for this student yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($grades as $g): ?>
                                <tr>
                                    <td>
                                        <span class="fw-semibold"><?= esc($g['subject_code']) ?></span>
                                        <div class="small text-muted"><?= esc($g['subject_name']) ?></div>
                                    </td>
                                    <td><?= esc($g['exam_type']) ?></td>
                                    <td><?= esc($g['obtained_marks'] . ' / ' . $g['total_marks']) ?></td>
                                    <td><?= esc($g['percentage']) ?>%</td>
                                    <td>
                                        <span class="badge <?= $g['grade'] === 'F' ? 'text-bg-danger' : 'text-bg-primary' ?>">
                                            <?= esc($g['grade']) ?>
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
