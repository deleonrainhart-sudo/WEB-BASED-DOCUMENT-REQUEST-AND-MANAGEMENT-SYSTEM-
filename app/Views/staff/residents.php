<?php \App\Core\View::setTitle('Verify residents'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Account verification</p>
        <h1>Residents</h1>
    </div>
</div>

<section class="card">
    <div class="tabs">
        <?php foreach (['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'] as $key => $label): ?>
            <a href="<?= e(url('staff/residents?status=' . $key)) ?>" class="<?= $status === $key ? 'active' : '' ?>"><?= e($label) ?> (<?= (int) $counts[$key] ?>)</a>
        <?php endforeach; ?>
    </div>
    <form method="get" class="filters">
        <input type="hidden" name="status" value="<?= e($status) ?>">
        <label>Search name or email
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search...">
        </label>
        <button class="btn btn-sm" type="submit">Search</button>
    </form>

    <?php if (!$rows): ?>
        <p class="empty">No residents in this list.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Name</th><th>Email</th><th>Address</th><th>Birthdate</th><th>Registered</th><th>Valid ID</th><th><?= $status === 'pending' ? 'Decision' : 'Remarks' ?></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $u): ?>
                <tr>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['address']) ?></td>
                    <td><?= e(fdate($u['birthdate'])) ?></td>
                    <td><?= e(fdate($u['created_at'])) ?></td>
                    <td><?php if ($u['valid_id_path']): ?><a href="<?= e(url('files/id/' . $u['user_id'])) ?>" target="_blank" rel="noopener">View ID</a><?php endif; ?></td>
                    <td>
                        <?php if ($status === 'pending'): ?>
                            <form method="post" action="<?= e(url('staff/residents/' . $u['user_id'] . '/verify')) ?>" class="inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-primary" type="submit">Verify</button>
                            </form>
                            <form method="post" action="<?= e(url('staff/residents/' . $u['user_id'] . '/reject')) ?>" class="inline reject-form">
                                <?= csrf_field() ?>
                                <input type="text" name="remarks" placeholder="Reason for rejecting" maxlength="255" required>
                                <button class="btn btn-sm btn-danger" type="submit">Reject</button>
                            </form>
                        <?php else: ?>
                            <?= e($u['verification_remarks'] ?? '') ?: '<span class="muted">-</span>' ?>
                            <?php if ($status === 'rejected'): ?>
                                <form method="post" action="<?= e(url('staff/residents/' . $u['user_id'] . '/undo-reject')) ?>" class="inline" data-confirm="Restore this registration to Pending?">
                                    <?= csrf_field() ?><button class="btn btn-sm" type="submit">Undo rejection</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php \App\Core\View::partial('pagination', compact('page', 'perPage', 'total')); ?>
    <?php endif; ?>
</section>
