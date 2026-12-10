<?php \App\Core\View::setTitle('Edit staff account'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow"><a href="<?= e(url('admin/staff')) ?>">&larr; Staff accounts</a></p>
        <h1>Edit staff account</h1>
    </div>
</div>
<section class="card narrow-form">
    <form method="post" action="<?= e(url('admin/staff/' . $member['user_id'])) ?>">
        <?= csrf_field() ?>
        <label>Full name
            <input type="text" name="full_name" value="<?= old('full_name', $member['full_name']) ?>" maxlength="120" required>
        </label>
        <label>Email address
            <input type="email" name="email" value="<?= old('email', $member['email']) ?>" maxlength="150" required>
        </label>
        <label>Reset password <small class="muted">(leave blank to keep the current one)</small>
            <input type="password" name="password" minlength="8" autocomplete="new-password">
        </label>
        <button class="btn btn-primary" type="submit">Save changes</button>
    </form>
</section>
