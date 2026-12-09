<?php \App\Core\View::setTitle('Server error'); ?>
<section class="card center narrow">
    <h1>500 &middot; Something went wrong</h1>
    <p class="muted">The system could not complete your request.</p>
    <?php if (!empty($message)): ?><pre class="error-detail"><?= e($message) ?></pre><?php endif; ?>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Go to my homepage</a>
</section>
