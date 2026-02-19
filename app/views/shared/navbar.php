<?php
// app/views/shared/navbar.php
// Usage: <?php require VIEW_PATH . '/shared/navbar.php'; ?>
// Expects: $pageTitle (string), $activeNav (string)

$user     = Auth::user();
$roleName = ROLE_LABELS[$user['role_id']] ?? 'user';
$initials = implode('', array_map(fn($w) => strtoupper($w[0]),
             array_slice(explode(' ', $user['full_name']), 0, 2)));

// Nav items per role
$navItems = match ((int) $user['role_id']) {
    ROLE_TEACHER => [
        ['icon' => 'bi-speedometer2', 'label' => __('nav_dashboard'),   'url' => 'teacher/dashboard'],
        ['icon' => 'bi-journal-text', 'label' => __('nav_assignments'),  'url' => 'teacher/assignments'],
        ['icon' => 'bi-bar-chart',    'label' => __('nav_grades'),       'url' => 'teacher/grades'],
        ['icon' => 'bi-file-earmark-text', 'label' => __('nav_reports'), 'url' => 'teacher/reports'],
    ],
    ROLE_PRINCIPAL => [
        ['icon' => 'bi-speedometer2', 'label' => __('nav_dashboard'),   'url' => 'principal/dashboard'],
        ['icon' => 'bi-people',       'label' => __('nav_users'),        'url' => 'principal/users'],
        ['icon' => 'bi-diagram-3',    'label' => __('nav_classes'),      'url' => 'principal/classes'],
        ['icon' => 'bi-file-earmark-text', 'label' => __('nav_reports'), 'url' => 'principal/reports'],
    ],
    ROLE_STUDENT => [
        ['icon' => 'bi-speedometer2', 'label' => __('nav_dashboard'),   'url' => 'student/dashboard'],
        ['icon' => 'bi-journal-text', 'label' => __('nav_assignments'),  'url' => 'student/assignments'],
        ['icon' => 'bi-bar-chart',    'label' => __('nav_grades'),       'url' => 'student/grades'],
    ],
    ROLE_PARENT => [
        ['icon' => 'bi-speedometer2', 'label' => __('nav_dashboard'),   'url' => 'parent/dashboard'],
        ['icon' => 'bi-bar-chart',    'label' => __('nav_grades'),       'url' => 'parent/grades'],
    ],
    default => [],
};
?>

<!-- ── Sidebar ────────────────────────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">
    <!-- Brand -->
    <a href="<?= APP_URL ?>/<?= $roleName ?>/dashboard" class="sidebar-brand">
        <i class="bi bi-mortarboard-fill text-primary"></i>
        <?= e(APP_NAME) ?>
    </a>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section-label"><?= __('nav_dashboard') ?></div>
        <?php foreach ($navItems as $item): ?>
        <a href="<?= APP_URL ?>/<?= $item['url'] ?>"
           class="nav-link <?= ($activeNav ?? '') === $item['url'] ? 'active' : '' ?>">
            <i class="bi <?= e($item['icon']) ?>"></i>
            <span><?= e($item['label']) ?></span>
        </a>
        <?php endforeach; ?>

        <div class="nav-section-label mt-3"><?= __('nav_settings') ?></div>
        <a href="<?= APP_URL ?>/profile" class="nav-link <?= ($activeNav ?? '') === 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person"></i>
            <span><?= __('nav_profile') ?></span>
        </a>
        <a href="<?= APP_URL ?>/logout" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span><?= __('logout') ?></span>
        </a>
    </nav>

    <!-- User card at bottom -->
    <div class="p-3 border-top border-secondary-subtle">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar"><?= e($initials) ?></div>
            <div class="overflow-hidden">
                <div class="text-white small fw-semibold text-truncate"><?= e($user['full_name']) ?></div>
                <div class="fs-xs opacity-50"><?= e(ucfirst($roleName)) ?></div>
            </div>
        </div>
    </div>
</aside>

<!-- ── Main Content wrapper ────────────────────────────────────────────────── -->
<div class="main-content">

    <!-- Top Navbar -->
    <header class="top-navbar">
        <div class="d-flex align-items-center gap-3">
            <!-- Mobile menu toggle -->
            <button class="btn btn-sm btn-outline-secondary d-lg-none border-0"
                    id="sidebarToggle" aria-label="Toggle menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h6 class="page-title"><?= e($pageTitle ?? APP_NAME) ?></h6>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- Dark Mode toggle -->
            <div class="dark-toggle <?= ($_SESSION['dark_mode'] ?? false) ? 'on' : '' ?>"
                 id="darkToggle" title="<?= __('dark_mode') ?>">
            </div>

            <!-- Notifications -->
            <div class="position-relative">
                <button class="btn btn-sm btn-outline-secondary border-0 position-relative"
                        id="notifBtn" aria-label="<?= __('notifications') ?>">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="notif-badge d-none" id="notifCount">0</span>
                </button>
                <!-- Dropdown populated via JS -->
                <div class="dropdown-menu dropdown-menu-end shadow p-0" id="notifDropdown"
                     style="width:320px; max-height:400px; overflow-y:auto;">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <strong><?= __('notifications') ?></strong>
                        <a href="#" class="small" id="markAllRead"><?= __('mark_all_read') ?></a>
                    </div>
                    <div id="notifList">
                        <p class="p-3 text-muted small mb-0"><?= __('no_notifications') ?></p>
                    </div>
                </div>
            </div>

            <!-- User avatar + dropdown -->
            <div class="dropdown">
                <button class="btn btn-sm border-0 p-0 d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar"><?= e($initials) ?></div>
                    <span class="d-none d-md-inline small fw-medium"><?= e($user['full_name']) ?></span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= APP_URL ?>/profile">
                        <i class="bi bi-person me-2"></i><?= __('nav_profile') ?>
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/logout">
                        <i class="bi bi-box-arrow-right me-2"></i><?= __('logout') ?>
                    </a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php foreach (($flash ?? []) as $msg): ?>
    <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : e($msg['type']) ?> alert-dismissible fade show m-3 mb-0 py-2" role="alert">
        <?= e($msg['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endforeach; ?>
