<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><?= $subject ? 'Edit Subject' : 'Add Subject' ?></h2>
        <p class="text-muted mb-0">Enter course code, title, and credit hours.</p>
    </div>
    <a href="<?= base_url('subjects') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width: 640px;">
    <div class="card-body p-4">
        <form action="<?= $subject ? base_url('subjects/update/' . $subject['id']) : base_url('subjects/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label for="subject_code" class="form-label fw-medium">Subject Code <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        class="form-control"
                        id="subject_code"
                        name="subject_code"
                        value="<?= esc(old('subject_code', $subject['subject_code'] ?? '')) ?>"
                        placeholder="e.g. SE-101"
                        required
                    >
                </div>
                <div class="col-md-7">
                    <label for="credit_hours" class="form-label fw-medium">Credit Hours <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        class="form-control"
                        id="credit_hours"
                        name="credit_hours"
                        min="1"
                        max="10"
                        value="<?= esc(old('credit_hours', $subject['credit_hours'] ?? 3)) ?>"
                        required
                    >
                </div>
            </div>

            <div class="mb-4">
                <label for="subject_name" class="form-label fw-medium">Subject Name <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="subject_name"
                    name="subject_name"
                    value="<?= esc(old('subject_name', $subject['subject_name'] ?? '')) ?>"
                    placeholder="e.g. Software Engineering Fundamentals"
                    required
                >
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $subject ? 'Update Subject' : 'Save Subject' ?>
                </button>
                <a href="<?= base_url('subjects') ?>" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
