<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <div>
        <h2 class="h4 fw-bold mb-1">Student Result Card</h2>
        <p class="text-muted mb-0">Academic performance transcript and overall summary.</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i> Print Transcript
        </button>
        <a href="<?= base_url('grading') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4 p-md-5">
        <div class="text-center border-bottom pb-3 mb-4">
            <h3 class="h4 fw-bold mb-1">Student Management System</h3>
            <div class="text-muted">Official Academic Result Card</div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div><span class="text-muted">Student Name:</span> <strong><?= esc($student['name']) ?></strong></div>
                <div><span class="text-muted">Roll Number:</span> <strong><?= esc($student['roll_no']) ?></strong></div>
                <div><span class="text-muted">Email:</span> <?= esc($student['email']) ?></div>
            </div>
            <div class="col-sm-6 text-sm-end">
                <div><span class="text-muted">Class:</span> <strong><?= esc($student['class_name'] . ($student['section'] ? ' - ' . $student['section'] : '')) ?></strong></div>
                <div><span class="text-muted">Session:</span> <strong><?= esc($student['session_name']) ?></strong></div>
                <div><span class="text-muted">Status:</span> <?= esc($student['status']) ?></div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Subject</th>
                        <th>Exam Type</th>
                        <th class="text-end">Obtained</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Percentage</th>
                        <th class="text-center">Grade</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No grade records found for this student.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($row['subject_code']) ?></td>
                                <td><?= esc($row['subject_name']) ?></td>
                                <td><?= esc($row['exam_type']) ?></td>
                                <td class="text-end"><?= esc($row['obtained_marks']) ?></td>
                                <td class="text-end"><?= esc($row['total_marks']) ?></td>
                                <td class="text-end"><?= esc($row['percentage']) ?>%</td>
                                <td class="text-center fw-bold"><?= esc($row['grade']) ?></td>
                                <td><?= esc($row['remarks']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (! empty($records)): ?>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="3">Overall Total</td>
                            <td class="text-end"><?= number_format($totalObtained, 2) ?></td>
                            <td class="text-end"><?= number_format($totalMax, 2) ?></td>
                            <td class="text-end"><?= number_format($overall['percentage'], 2) ?>%</td>
                            <td class="text-center"><?= esc($overall['grade']) ?></td>
                            <td><?= esc($overall['remarks']) ?></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
