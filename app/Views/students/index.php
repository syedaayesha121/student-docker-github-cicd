<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Students</h2>
        <p class="text-muted mb-0">Browse, search, and manage student enrollments.</p>
    </div>
    <a href="<?= base_url('students/create') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Add Student
    </a>
</div>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= base_url('students') ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-medium">Search</label>
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    value="<?= esc($filters['q'] ?? '') ?>"
                    placeholder="Roll no, name, or email..."
                >
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int) ($filters['class_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['class_name'] . ($c['section'] ? ' - ' . $c['section'] : '')) ?>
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
                <a href="<?= base_url('students') ?>" class="btn btn-outline-secondary" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Session</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No students match the selected criteria.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($student['roll_no']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($student['name']) ?></div>
                                <div class="small text-muted"><?= esc($student['email']) ?></div>
                            </td>
                            <td><?= esc($student['class_name'] . ($student['section'] ? ' - ' . $student['section'] : '')) ?></td>
                            <td><?= esc($student['session_name']) ?></td>
                            <td>
                                <span class="badge <?= $student['status'] === 'Active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                    <?= esc($student['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= base_url('students/' . $student['id']) ?>" class="btn btn-sm btn-outline-info" title="View Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('grading/transcript/' . $student['id']) ?>" class="btn btn-sm btn-outline-success" title="Result Card">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </a>
                                    <a href="<?= base_url('students/edit/' . $student['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('students/delete/' . $student['id']) ?>" method="post" onsubmit="return confirm('Delete this student and all their grade records?');">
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
    <?php if ($pager->getPageCount() > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
