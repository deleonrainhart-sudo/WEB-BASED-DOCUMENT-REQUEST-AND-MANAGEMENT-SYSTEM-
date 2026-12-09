<?php \App\Core\View::setTitle('Session expired'); ?>
<section class="card center narrow">
    <h1>419 &middot; Session expired</h1>
    <p class="muted">Your form expired. Please go back, refresh the page and try again.</p>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Go to my homepage</a>
</section>
