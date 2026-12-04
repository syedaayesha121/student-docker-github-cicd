<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> | Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="sms-wrapper">
    <!-- Mobile Backdrop -->
    <div class="sms-backdrop" id="smsBackdrop"></div>

    <!-- Sidebar -->
    <aside class="sms-sidebar" id="smsSidebar">
        <a href="<?= base_url('/') ?>" class="sms-brand">
            <span class="sms-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <div>
                <div class="fw-bold lh-1">SMS Portal</div>
                <small class="text-secondary" style="font-size: 0.72rem;">Academic Admin</small>
            </div>
        </a>

        <nav class="sms-nav">
            <div class="sms-nav-label">Overview</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>" class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
            </ul>

            <div class="sms-nav-label mt-2">Academics</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?= base_url('students') ?>" class="nav-link <?= ($activeMenu ?? '') === 'students' ? 'active' : '' ?>">
                        <i class="bi bi-people-fill"></i> Students
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('classes') ?>" class="nav-link <?= ($activeMenu ?? '') === 'classes' ? 'active' : '' ?>">
                        <i class="bi bi-building"></i> Classes
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('subjects') ?>" class="nav-link <?= ($activeMenu ?? '') === 'subjects' ? 'active' : '' ?>">
                        <i class="bi bi-book-half"></i> Subjects
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('sessions') ?>" class="nav-link <?= ($activeMenu ?? '') === 'sessions' ? 'active' : '' ?>">
                        <i class="bi bi-calendar3"></i> Sessions
                    </a>
                </li>
            </ul>

            <div class="sms-nav-label mt-2">Assessment</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?= base_url('grading') ?>" class="nav-link <?= ($activeMenu ?? '') === 'grading' ? 'active' : '' ?>">
                        <i class="bi bi-award-fill"></i> Grading & Results
                    </a>
                </li>
            </ul>
        </nav>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="sms-main">
        <header class="sms-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 mb-0 fw-semibold"><?= esc($title ?? 'Dashboard') ?></h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge text-bg-light border d-none d-sm-inline-flex align-items-center gap-1 py-2 px-3">
                    <i class="bi bi-person-circle text-primary"></i>
                    <?= esc(session()->get('adminName') ?? 'Admin') ?>
                </span>
            </div>
        </header>

        <main class="sms-content">
            <?= $this->include('partials/alerts') ?>
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="sms-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Student Management System &mdash; Software Engineering Project</span>
            <span>CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> &bull; PHP <?= esc(PHP_VERSION) ?></span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('smsSidebar');
    const backdrop = document.getElementById('smsBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    function toggleSidebar() {
        sidebar.classList.toggle('show');
        backdrop.classList.toggle('show');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }
    if (backdrop) {
        backdrop.addEventListener('click', toggleSidebar);
    }
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
