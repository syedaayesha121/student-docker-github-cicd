<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><?= $record ? 'Edit Marks' : 'Record Marks' ?></h2>
        <p class="text-muted mb-0">Percentage and letter grade are automatically calculated on save.</p>
    </div>
    <a href="<?= base_url('grading') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width: 720px;">
    <div class="card-body p-4">
        <form action="<?= $record ? base_url('grading/update/' . $record['id']) : base_url('grading/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="student_id" class="form-label fw-medium">Student <span class="text-danger">*</span></label>
                    <?php $selectedStudent = (int) old('student_id', $record['student_id'] ?? 0); ?>
                    <select id="student_id" name="student_id" class="form-select" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $st): ?>
                            <option value="<?= $st['id'] ?>" <?= $selectedStudent === (int) $st['id'] ? 'selected' : '' ?>>
                                <?= esc($st['roll_no'] . ' - ' . $st['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="subject_id" class="form-label fw-medium">Subject <span class="text-danger">*</span></label>
                    <?php $selectedSubject = (int) old('subject_id', $record['subject_id'] ?? 0); ?>
                    <select id="subject_id" name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $sub): ?>
                            <option value="<?= $sub['id'] ?>" <?= $selectedSubject === (int) $sub['id'] ? 'selected' : '' ?>>
                                <?= esc($sub['subject_code'] . ' - ' . $sub['subject_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="session_id" class="form-label fw-medium">Academic Session <span class="text-danger">*</span></label>
                    <?php $selectedSession = (int) old('session_id', $defaultSessionId ?? 0); ?>
                    <select id="session_id" name="session_id" class="form-select" required>
                        <option value="">Select Session</option>
                        <?php foreach ($sessions as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $selectedSession === (int) $s['id'] ? 'selected' : '' ?>>
                                <?= esc($s['session_name']) ?><?= (int) $s['is_active'] === 1 ? ' (Active)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="exam_type" class="form-label fw-medium">Exam Type <span class="text-danger">*</span></label>
                    <?php $examType = old('exam_type', $record['exam_type'] ?? 'Final Exam'); ?>
                    <select id="exam_type" name="exam_type" class="form-select" required>
                        <option value="Midterm Exam" <?= $examType === 'Midterm Exam' ? 'selected' : '' ?>>Midterm Exam</option>
                        <option value="Final Exam" <?= $examType === 'Final Exam' ? 'selected' : '' ?>>Final Exam</option>
                        <option value="Quiz / Assignment" <?= $examType === 'Quiz / Assignment' ? 'selected' : '' ?>>Quiz / Assignment</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="obtained_marks" class="form-label fw-medium">Obtained Marks <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        class="form-control"
                        id="obtained_marks"
                        name="obtained_marks"
                        value="<?= esc(old('obtained_marks', $record['obtained_marks'] ?? '')) ?>"
                        placeholder="e.g. 84"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="total_marks" class="form-label fw-medium">Total Marks <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="1"
                        class="form-control"
                        id="total_marks"
                        name="total_marks"
                        value="<?= esc(old('total_marks', $record['total_marks'] ?? '100')) ?>"
                        required
                    >
                </div>
            </div>

            <div class="alert alert-light border mt-4 small mb-4">
                <strong>Grading Scale:</strong>
                A+ (&ge;85%), A (&ge;75%), B (&ge;65%), C (&ge;55%), D (&ge;50%), F (&lt;50%)
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $record ? 'Update Marks' : 'Save Marks' ?>
                </button>
                <a href="<?= base_url('grading') ?>" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
