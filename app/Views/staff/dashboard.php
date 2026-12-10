<?php \App\Core\View::setTitle('Staff home'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Barangay staff homepage</p>
        <h1>Work queue</h1>
        <p class="muted">Verify residents, process requests, record payments and release documents.</p>
    </div>
</div>

<div class="stats">
    <a class="stat" href="<?= e(url('staff/residents?status=pending')) ?>"><span class="stat-num"><?= (int) $verification['pending'] ?></span><span class="stat-label">Registrations to verify</span></a>
    <a class="stat" href="<?= e(url('staff/requests?status=pending')) ?>"><span class="stat-num"><?= (int) $counts['pending'] ?></span><span class="stat-label">Requests to review</span></a>
    <a class="stat" href="<?= e(url('staff/requests?status=approved')) ?>"><span class="stat-num"><?= (int) $counts['approved'] ?></span><span class="stat-label">Waiting for captain's signature</span></a>
    <a class="stat" href="<?= e(url('staff/requests?status=signed')) ?>"><span class="stat-num"><?= (int) $counts['signed'] ?></span><span class="stat-label">Signed, ready to release</span></a>
</div>

<section class="card">
    <div class="card-head">
        <h2>Oldest requests waiting for review</h2>
        <a href="<?= e(url('staff/requests')) ?>">All requests</a>
    </div>
    <?php if (!$pending): ?>
        <p class="empty">No pending requests. Nice work!</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Resident</th><th>Document</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($pending as $r): ?>
                <tr>
                    <td><?= (int) $r['request_id'] ?></td>
                    <td><?= e($r['resident_name']) ?></td>
                    <td><?= e($r['document_name']) ?></td>
                    <td><?= e(fdatetime($r['created_at'])) ?></td>
                    <td><a class="btn btn-sm" href="<?= e(url('staff/requests/' . $r['request_id'])) ?>">Review</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
