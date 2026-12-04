<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Academic Sessions</h2>
        <p class="text-muted mb-0">Manage academic years and choose the active session.</p>
    </div>
    <a href="<?= base_url('sessions/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Session
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Session Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sessions)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No sessions found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($sessions as $index => $session): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="fw-semibold"><?= esc($session['session_name']) ?></td>
                            <td><?= esc($session['start_date'] ?: '—') ?></td>
                            <td><?= esc($session['end_date'] ?: '—') ?></td>
                            <td>
                                <?php if ((int) $session['is_active'] === 1): ?>
                                    <span class="badge text-bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <?php if ((int) $session['is_active'] !== 1): ?>
                                        <form action="<?= base_url('sessions/activate/' . $session['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Set Active">
                                                <i class="bi bi-check2-circle"></i> Activate
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="<?= base_url('sessions/edit/' . $session['id']) ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('sessions/delete/' . $session['id']) ?>" method="post" onsubmit="return confirm('Delete this session?');">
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
