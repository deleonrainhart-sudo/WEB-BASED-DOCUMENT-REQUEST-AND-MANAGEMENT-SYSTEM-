<?php \App\Core\View::setTitle('Resident home'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Resident homepage</p>
        <h1>Hello, <?= e(explode(' ', trim($user['full_name']))[0]) ?></h1>
        <p class="muted">Request barangay documents online and follow their progress.</p>
    </div>
    <?php if ($user['verification_status'] === 'verified'): ?>
        <a class="btn btn-primary" href="<?= e(url('resident/requests/new')) ?>">+ New request</a>
    <?php endif; ?>
</div>

<?php if ($user['verification_status'] === 'pending'): ?>
    <div class="alert alert-info"><strong>Waiting for verification.</strong> Barangay staff are checking your valid ID. You can submit requests once your account is verified.</div>
<?php elseif ($user['verification_status'] === 'rejected'): ?>
    <div class="alert alert-error"><strong>Your registration was rejected.</strong> Reason: <?= e($user['verification_remarks']) ?>.
        <a href="<?= e(url('resident/profile')) ?>">Upload a new valid ID</a> to have it checked again.</div>
<?php endif; ?>

<div class="stats">
    <div class="stat"><span class="stat-num"><?= (int) $counts['pending'] ?></span><span class="stat-label">Pending review</span></div>
    <div class="stat"><span class="stat-num"><?= (int) ($counts['approved'] + $counts['signed']) ?></span><span class="stat-label">In progress</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $counts['released'] ?></span><span class="stat-label">Released</span></div>
    <div class="stat"><span class="stat-num"><?= (int) ($counts['rejected'] + $counts['cancelled']) ?></span><span class="stat-label">Rejected / cancelled</span></div>
</div>

<section class="card">
    <div class="card-head">
        <h2>Recent requests</h2>
        <a href="<?= e(url('resident/requests')) ?>">View all</a>
    </div>
    <?php if (!$recent): ?>
        <p class="empty">You have not requested any document yet.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Document</th><th>Submitted</th><th>Status</th><th>Pickup</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td><?= (int) $r['request_id'] ?></td>
                    <td><?= e($r['document_name']) ?></td>
                    <td><?= e(fdate($r['created_at'])) ?></td>
                    <td><?= status_badge($r['status']) ?></td>
                    <td><?= e(fdate($r['pickup_date'])) ?: '<span class="muted">-</span>' ?></td>
                    <td><a href="<?= e(url('resident/requests/' . $r['request_id'])) ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
