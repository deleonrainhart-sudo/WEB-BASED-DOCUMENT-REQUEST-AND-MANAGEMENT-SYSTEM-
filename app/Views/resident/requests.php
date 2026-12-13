<?php \App\Core\View::setTitle('My requests'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Request history</p>
        <h1>My requests</h1>
    </div>
    <a class="btn btn-primary" href="<?= e(url('resident/requests/new')) ?>">+ New request</a>
</div>

<section class="card">
    <form method="get" class="filters">
        <label>Status
            <select name="status" onchange="this.form.submit()">
                <option value="">All</option>
                <?php foreach (['pending', 'approved', 'signed', 'released', 'rejected', 'cancelled'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <noscript><button class="btn btn-sm">Filter</button></noscript>
    </form>

    <?php if (!$rows): ?>
        <p class="empty">No requests found.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Document</th><th>Purpose</th><th>Submitted</th><th>Status</th><th>Pickup</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= (int) $r['request_id'] ?></td>
                    <td><?= e($r['document_name']) ?></td>
                    <td><?= e($r['purpose']) ?></td>
                    <td><?= e(fdate($r['created_at'])) ?></td>
                    <td><?= status_badge($r['status']) ?></td>
                    <td><?= e(fdate($r['pickup_date'])) ?: '<span class="muted">-</span>' ?></td>
                    <td><a href="<?= e(url('resident/requests/' . $r['request_id'])) ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php \App\Core\View::partial('pagination', compact('page', 'perPage', 'total')); ?>
    <?php endif; ?>
</section>
