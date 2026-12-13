<?php \App\Core\View::setTitle('Page not found'); ?>
<section class="card center narrow">
    <h1>404 &middot; Page not found</h1>
    <p class="muted">The page you are looking for does not exist.</p>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Go to my homepage</a>
</section>
