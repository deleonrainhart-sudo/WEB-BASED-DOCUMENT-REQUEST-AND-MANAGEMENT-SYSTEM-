<?php use App\Core\Config; \App\Core\View::setTitle('Log in'); ?>
<div class="auth-wrap">
    <section class="card auth-card">
        <?php if (is_file(ROOT_PATH . '/assets/img/banner.png')): ?>
            <img class="login-banner" src="<?= e(asset('img/banner.png')) ?>" alt="Barangay Alapan 1-B Document Request and Management System">
        <?php endif; ?>
        <?php if (is_file(ROOT_PATH . '/assets/img/logo.png')): ?>
            <img class="login-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Barangay Alapan 1-B logo">
        <?php endif; ?>
        <h1>Log in</h1>
        <p class="muted">Barangay Alapan 1-B Document Request and Management System</p>
        <form method="post" action="<?= e(url('login')) ?>">
            <?= csrf_field() ?>
            <label>Email address
                <input type="email" name="email" value="<?= old('email') ?>" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button class="btn btn-primary btn-block" type="submit">Log in</button>
        </form>
        <p class="center">New resident? <a href="<?= e(url('register')) ?>">Create an account</a></p>

        <?php if (Config::get('app.debug')): ?>
            <div class="demo-box">
                <strong>Demo accounts</strong> <small>(shown because debug mode is on)</small>
                <table>
                    <tr><td>Resident</td><td>maria.santos@example.com</td><td>Resident@12345</td></tr>
                    <tr><td>Staff</td><td>staff.secretary@alapan1b.test</td><td>Staff@12345</td></tr>
                    <tr><td>Administrator</td><td>captain@alapan1b.test</td><td>Admin@12345</td></tr>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
