<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Classes &amp; Sections</h2>
        <p class="text-muted mb-0">Organize programs, semesters, or grade levels.</p>
    </div>
    <a href="<?= base_url('classes/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Class
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Class Name</th>
                    <th>Section / Semester</th>
                    <th>Description</th>
                    <th>Students</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No classes found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $index => $classItem): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="fw-semibold"><?= esc($classItem['class_name']) ?></td>
                            <td><?= esc($classItem['section'] ?: '—') ?></td>
                            <td class="text-muted small"><?= esc($classItem['description'] ?: '—') ?></td>
                            <td><span class="badge text-bg-light border"><?= esc((string) $classItem['student_count']) ?></span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= base_url('classes/edit/' . $classItem['id']) ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('classes/delete/' . $classItem['id']) ?>" method="post" onsubmit="return confirm('Delete this class?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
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
