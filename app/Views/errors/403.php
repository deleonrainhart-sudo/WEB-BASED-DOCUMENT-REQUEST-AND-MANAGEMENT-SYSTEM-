<?php \App\Core\View::setTitle('Access denied'); ?>
<section class="card center narrow">
    <h1>403 &middot; Access denied</h1>
    <p class="muted">You do not have permission to open this page.</p>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Go to my homepage</a>
</section>
