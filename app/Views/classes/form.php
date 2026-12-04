<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><?= $classItem ? 'Edit Class' : 'Add Class' ?></h2>
        <p class="text-muted mb-0">Specify the class or program name and section.</p>
    </div>
    <a href="<?= base_url('classes') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width: 640px;">
    <div class="card-body p-4">
        <form action="<?= $classItem ? base_url('classes/update/' . $classItem['id']) : base_url('classes/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="class_name" class="form-label fw-medium">Class / Program Name <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="class_name"
                    name="class_name"
                    value="<?= esc(old('class_name', $classItem['class_name'] ?? '')) ?>"
                    placeholder="e.g. BS Software Engineering"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="section" class="form-label fw-medium">Section / Semester</label>
                <input
                    type="text"
                    class="form-control"
                    id="section"
                    name="section"
                    value="<?= esc(old('section', $classItem['section'] ?? '')) ?>"
                    placeholder="e.g. Semester 1 or Section A"
                >
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-medium">Description</label>
                <textarea
                    class="form-control"
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Optional notes about this class"
                ><?= esc(old('description', $classItem['description'] ?? '')) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $classItem ? 'Update Class' : 'Save Class' ?>
                </button>
                <a href="<?= base_url('classes') ?>" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
