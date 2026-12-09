<?php \App\Core\View::setTitle('Staff accounts'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Staff account management</p>
        <h1>Staff accounts</h1>
    </div>
</div>

<div class="grid-2 grid-form-first">
    <section class="card">
        <h2>Add a staff account</h2>
        <form method="post" action="<?= e(url('admin/staff')) ?>">
            <?= csrf_field() ?>
            <label>Full name
                <input type="text" name="full_name" value="<?= old('full_name') ?>" maxlength="120" required>
            </label>
            <label>Email address
                <input type="email" name="email" value="<?= old('email') ?>" maxlength="150" required>
            </label>
            <label>Temporary password (at least 8 characters)
                <input type="password" name="password" minlength="8" required autocomplete="new-password">
            </label>
            <button class="btn btn-primary" type="submit">Create account</button>
        </form>
    </section>

    <section class="card">
        <h2>Current staff</h2>
        <?php if (!$staff): ?>
            <p class="empty">No staff accounts yet.</p>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Name</th><th>Email</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($staff as $s): ?>
                    <tr>
                        <td><?= e($s['full_name']) ?></td>
                        <td><?= e($s['email']) ?></td>
                        <td><?= (int) $s['is_active'] === 1 ? '<span class="badge badge-released">Active</span>' : '<span class="badge badge-cancelled">Deactivated</span>' ?></td>
                        <td>
                            <a href="<?= e(url('admin/staff/' . $s['user_id'])) ?>">Edit</a>
                            <form method="post" action="<?= e(url('admin/staff/' . $s['user_id'] . '/toggle')) ?>" class="inline" data-confirm="<?= (int) $s['is_active'] === 1 ? 'Deactivate this account? They will no longer be able to log in.' : 'Reactivate this account?' ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm <?= (int) $s['is_active'] === 1 ? 'btn-danger' : '' ?>" type="submit"><?= (int) $s['is_active'] === 1 ? 'Deactivate' : 'Reactivate' ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>
</div>
