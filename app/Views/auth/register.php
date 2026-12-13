<?php \App\Core\View::setTitle('Register'); ?>
<div class="auth-wrap">
    <section class="card auth-card wide">
        <h1>Resident registration</h1>
        <p class="muted">Create an account to request barangay documents online. Barangay staff will verify your valid ID before you can submit requests.</p>
        <form method="post" action="<?= e(url('register')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label>Full name
                <input type="text" name="full_name" value="<?= old('full_name') ?>" maxlength="120" required>
            </label>
            <div class="row">
                <label>Birthdate
                    <input type="date" name="birthdate" value="<?= old('birthdate') ?>" max="<?= e(date('Y-m-d')) ?>" required>
                </label>
                <label>Email address
                    <input type="email" name="email" value="<?= old('email') ?>" maxlength="150" required>
                </label>
            </div>
            <label>Complete address (include purok or street)
                <input type="text" name="address" value="<?= old('address') ?>" maxlength="255" required>
            </label>
            <div class="row">
                <label>Password (at least 8 characters)
                    <input type="password" name="password" minlength="8" required>
                </label>
                <label>Confirm password
                    <input type="password" name="password_confirm" minlength="8" required>
                </label>
            </div>
            <label>Valid ID (JPG, PNG or PDF, up to 2 MB)
                <input type="file" name="valid_id" accept=".jpg,.jpeg,.png,.pdf" required>
            </label>
            <button class="btn btn-primary btn-block" type="submit">Register</button>
        </form>
        <p class="center">Already registered? <a href="<?= e(url('login')) ?>">Log in</a></p>
    </section>
</div>
