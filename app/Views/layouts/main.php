<?php
/**
 * Main page layout: top navigation (different links per role), flash messages and page content.
 * Variables: $content (rendered page). The title comes from View::setTitle().
 */
use App\Core\Auth;
use App\Core\Config;
use App\Core\Flash;

$me      = Auth::user();
$role    = $me['role'] ?? null;
$path    = '/' . trim(substr((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), strlen(base_path())), '/');
$appName = Config::get('app.name');

// Navigation per role: [label, path, exact-match?]
$nav = [
    'resident' => [
        ['Home', '/resident', true],
        ['My requests', '/resident/requests', false],
        ['New request', '/resident/requests/new', true],
        ['Profile', '/resident/profile', false],
    ],
    'staff' => [
        ['Home', '/staff', true],
        ['Residents', '/staff/residents', false],
        ['Requests', '/staff/requests', false],
    ],
    'admin' => [
        ['Home', '/admin', true],
        ['Sign requests', '/admin/requests', false],
        ['Staff', '/admin/staff', false],
        ['Document types', '/admin/document-types', false],
        ['Reports', '/admin/reports', false],
        ['Request logs', '/admin/logs', false],
    ],
][$role] ?? [];
// Put your logo at assets/img/logo.png (square PNG) and it replaces the green "B" tile everywhere.
$hasLogo = is_file(ROOT_PATH . '/assets/img/logo.png');
$roleLabel = ['resident' => 'Resident', 'staff' => 'Barangay Staff', 'admin' => 'Administrator'][$role] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(\App\Core\View::title() !== '' ? \App\Core\View::title() . ' | ' : '') ?><?= e($appName) ?></title>
    <script>document.documentElement.className += ' js';</script><?php /* lets the CSS know JavaScript works */ ?>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <?php if ($hasLogo): ?><link rel="icon" href="<?= e(asset('img/logo.png')) ?>" type="image/png"><?php endif; ?>
</head>
<body>
<header class="topbar" id="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= e(url('/')) ?>">
            <?php if ($hasLogo): ?>
                <img class="brand-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Barangay Alapan 1-B logo">
            <?php else: ?>
                <span class="brand-mark">B</span>
            <?php endif; ?>
            <span class="brand-text"><strong>Barangay Alapan 1-B</strong><small>Document Requests</small></span>
        </a>
        <?php if ($me): ?>
            <!-- Phones and tablets: this button opens/closes the menu (see assets/js/app.js). -->
            <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="topbar-panel" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
            <div class="topbar-panel" id="topbar-panel">
                <nav class="nav">
                    <?php foreach ($nav as [$label, $href, $exact]): ?>
                        <?php $active = $exact ? $path === $href : str_starts_with($path, $href); ?>
                        <a href="<?= e(url($href)) ?>" class="<?= $active ? 'active' : '' ?>"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </nav>
                <div class="usermenu">
                    <span class="who"><strong><?= e($me['full_name']) ?></strong><small><?= e($roleLabel) ?></small></span>
                    <form method="post" action="<?= e(url('logout')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-ghost btn-sm" type="submit">Log out</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</header>

<main class="container">
    <?php foreach (Flash::pull() as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="footer">
    <?= e($appName) ?> &middot; Imus, Cavite &middot; Final project for Application Development
</footer>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
