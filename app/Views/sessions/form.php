<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><?= $session ? 'Edit Academic Session' : 'Add Academic Session' ?></h2>
        <p class="text-muted mb-0">Define the academic term dates and status.</p>
    </div>
    <a href="<?= base_url('sessions') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width: 640px;">
    <div class="card-body p-4">
        <form action="<?= $session ? base_url('sessions/update/' . $session['id']) : base_url('sessions/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="session_name" class="form-label fw-medium">Session Name <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="session_name"
                    name="session_name"
                    value="<?= esc(old('session_name', $session['session_name'] ?? '')) ?>"
                    placeholder="e.g. 2026-2027"
                    required
                >
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="start_date" class="form-label fw-medium">Start Date</label>
                    <input
                        type="date"
                        class="form-control"
                        id="start_date"
                        name="start_date"
                        value="<?= esc(old('start_date', $session['start_date'] ?? '')) ?>"
                    >
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label fw-medium">End Date</label>
                    <input
                        type="date"
                        class="form-control"
                        id="end_date"
                        name="end_date"
                        value="<?= esc(old('end_date', $session['end_date'] ?? '')) ?>"
                    >
                </div>
            </div>

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    <?= old('is_active', $session['is_active'] ?? 0) ? 'checked' : '' ?>
                >
                <label class="form-check-label" for="is_active">
                    Set as Active Academic Session
                </label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $session ? 'Update Session' : 'Save Session' ?>
                </button>
                <a href="<?= base_url('sessions') ?>" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
