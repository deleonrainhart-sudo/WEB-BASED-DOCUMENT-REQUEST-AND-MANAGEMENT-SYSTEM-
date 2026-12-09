<?php \App\Core\View::setTitle('My profile'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Account</p>
        <h1>My profile</h1>
    </div>
    <div><?= verification_badge($user['verification_status']) ?></div>
</div>

<?php if ($user['verification_status'] === 'rejected'): ?>
    <div class="alert alert-error">Your registration was rejected: <?= e($user['verification_remarks']) ?>. Upload a clearer or different valid ID below to have it checked again.</div>
<?php endif; ?>

<section class="card narrow-form">
    <form method="post" action="<?= e(url('resident/profile')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>Full name
            <input type="text" name="full_name" value="<?= old('full_name', $user['full_name']) ?>" maxlength="120" required>
        </label>
        <div class="row">
            <label>Birthdate
                <input type="date" name="birthdate" value="<?= old('birthdate', $user['birthdate']) ?>" max="<?= e(date('Y-m-d')) ?>" required>
            </label>
            <label>Email (cannot be changed)
                <input type="email" value="<?= e($user['email']) ?>" disabled>
            </label>
        </div>
        <label>Complete address
            <input type="text" name="address" value="<?= old('address', $user['address']) ?>" maxlength="255" required>
        </label>
        <label>Replace valid ID (optional) <small>Current file: <a href="<?= e(url('files/id/' . $user['user_id'])) ?>" target="_blank" rel="noopener">view</a></small>
            <input type="file" name="valid_id" accept=".jpg,.jpeg,.png,.pdf">
        </label>

        <h3>Change password <small class="muted">(leave blank to keep your current password)</small></h3>
        <label>Current password
            <input type="password" name="current_password" autocomplete="current-password">
        </label>
        <div class="row">
            <label>New password
                <input type="password" name="new_password" minlength="8" autocomplete="new-password">
            </label>
            <label>Confirm new password
                <input type="password" name="new_password_confirm" minlength="8" autocomplete="new-password">
            </label>
        </div>
        <button class="btn btn-primary" type="submit">Save changes</button>
    </form>
</section>
