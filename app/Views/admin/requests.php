<?php \App\Core\View::setTitle('Sign requests'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Approve and sign</p>
        <h1>Requests</h1>
        <p class="muted">Requests approved by staff appear here. Signing makes them ready for printing and release.</p>
    </div>
</div>

<section class="card">
    <form method="get" class="filters">
        <label>Search resident or request #
            <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search...">
        </label>
        <label>Status
            <select name="status">
                <option value="">All</option>
                <?php foreach (['pending', 'approved', 'signed', 'released', 'rejected', 'cancelled'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Document
            <select name="type">
                <option value="">All</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= (int) $t['document_type_id'] ?>" <?= (string) $filters['type'] === (string) $t['document_type_id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-sm btn-primary" type="submit">Filter</button>
    </form>

    <?php if (!$rows): ?>
        <p class="empty">No requests match your filters.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Resident</th><th>Document</th><th>Submitted</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= (int) $r['request_id'] ?></td>
                    <td><?= e($r['resident_name']) ?></td>
                    <td><?= e($r['document_name']) ?></td>
                    <td><?= e(fdate($r['created_at'])) ?></td>
                    <td><?= status_badge($r['status']) ?></td>
                    <td>
                        <a href="<?= e(url('admin/requests/' . $r['request_id'])) ?>">View</a>
                        <?php if ($r['status'] === 'approved'): ?>
                            <form method="post" action="<?= e(url('admin/requests/' . $r['request_id'] . '/sign?return=list')) ?>" class="inline">
                                <?= csrf_field() ?><button class="btn btn-sm btn-primary" type="submit">Sign</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php \App\Core\View::partial('pagination', compact('page', 'perPage', 'total')); ?>
    <?php endif; ?>
</section>
