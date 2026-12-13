<?php \App\Core\View::setTitle('Request logs'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Audit trail</p>
        <h1>Request logs</h1>
        <p class="muted">Every status change: who made it and when.</p>
    </div>
</div>

<section class="card">
    <form method="get" class="filters">
        <label>Request #
            <input type="number" name="request_id" min="1" value="<?= e($filters['request_id']) ?>" placeholder="Any">
        </label>
        <label>New status
            <select name="status">
                <option value="">Any</option>
                <?php foreach (['pending', 'approved', 'signed', 'released', 'rejected', 'cancelled'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>From <input type="date" name="from" value="<?= e($filters['from']) ?>"></label>
        <label>To <input type="date" name="to" value="<?= e($filters['to']) ?>"></label>
        <button class="btn btn-sm btn-primary" type="submit">Filter</button>
        <a class="btn btn-sm btn-ghost" href="<?= e(url('admin/logs')) ?>">Reset</a>
    </form>

    <?php if (!$rows): ?>
        <p class="empty">No log entries match your filters.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>When</th><th>Request</th><th>Resident</th><th>Change</th><th>Done by</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $l): ?>
                <tr>
                    <td><?= e(fdatetime($l['changed_at'])) ?></td>
                    <td><a href="<?= e(url('admin/requests/' . $l['request_id'])) ?>">#<?= (int) $l['request_id'] ?></a> <small class="muted"><?= e($l['document_name']) ?></small></td>
                    <td><?= e($l['resident_name']) ?></td>
                    <td><?= $l['old_status'] ? status_badge($l['old_status']) . ' &rarr; ' : '<span class="muted">created</span> &rarr; ' ?><?= status_badge($l['new_status']) ?><?= log_note($l['old_status'], $l['new_status']) ?></td>
                    <td><?= e($l['changed_by_name']) ?> <small class="muted">(<?= e($l['changed_by_role']) ?>)</small></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php \App\Core\View::partial('pagination', compact('page', 'perPage', 'total')); ?>
    <?php endif; ?>
</section>
