<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><?= $student ? 'Edit Student' : 'Add Student' ?></h2>
        <p class="text-muted mb-0">Enter student personal details and academic placement.</p>
    </div>
    <a href="<?= base_url('students') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="<?= $student ? base_url('students/update/' . $student['id']) : base_url('students/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="roll_no" class="form-label fw-medium">Roll Number <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        class="form-control"
                        id="roll_no"
                        name="roll_no"
                        value="<?= esc(old('roll_no', $student['roll_no'] ?? '')) ?>"
                        placeholder="e.g. SE-2026-004"
                        required
                    >
                </div>

                <div class="col-md-8">
                    <label for="name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="<?= esc(old('name', $student['name'] ?? '')) ?>"
                        placeholder="Enter full name"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= esc(old('email', $student['email'] ?? '')) ?>"
                        placeholder="student@example.edu"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label fw-medium">Phone Number</label>
                    <input
                        type="text"
                        class="form-control"
                        id="phone"
                        name="phone"
                        value="<?= esc(old('phone', $student['phone'] ?? '')) ?>"
                        placeholder="0300-1234567"
                    >
                </div>

                <div class="col-md-4">
                    <label for="gender" class="form-label fw-medium">Gender <span class="text-danger">*</span></label>
                    <?php $gender = old('gender', $student['gender'] ?? 'Male'); ?>
                    <select id="gender" name="gender" class="form-select" required>
                        <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= $gender === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="date_of_birth" class="form-label fw-medium">Date of Birth</label>
                    <input
                        type="date"
                        class="form-control"
                        id="date_of_birth"
                        name="date_of_birth"
                        value="<?= esc(old('date_of_birth', $student['date_of_birth'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                    <?php $status = old('status', $student['status'] ?? 'Active'); ?>
                    <select id="status" name="status" class="form-select" required>
                        <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $status === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="class_id" class="form-label fw-medium">Class / Program <span class="text-danger">*</span></label>
                    <?php $selectedClass = (int) old('class_id', $student['class_id'] ?? 0); ?>
                    <select id="class_id" name="class_id" class="form-select" required>
                        <option value="">Select a Class</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selectedClass === (int) $c['id'] ? 'selected' : '' ?>>
                                <?= esc($c['class_name'] . ($c['section'] ? ' - ' . $c['section'] : '')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="session_id" class="form-label fw-medium">Academic Session <span class="text-danger">*</span></label>
                    <?php $selectedSession = (int) old('session_id', $defaultSessionId ?? 0); ?>
                    <select id="session_id" name="session_id" class="form-select" required>
                        <option value="">Select a Session</option>
                        <?php foreach ($sessions as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $selectedSession === (int) $s['id'] ? 'selected' : '' ?>>
                                <?= esc($s['session_name']) ?><?= (int) $s['is_active'] === 1 ? ' (Active)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label for="address" class="form-label fw-medium">Address</label>
                    <textarea
                        id="address"
                        name="address"
                        class="form-control"
                        rows="2"
                        placeholder="Residential address"
                    ><?= esc(old('address', $student['address'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> <?= $student ? 'Update Student' : 'Save Student' ?>
                </button>
                <a href="<?= base_url('students') ?>" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
