<?php \App\Core\View::setTitle('Administrator home'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Administrator homepage</p>
        <h1>Barangay overview</h1>
        <p class="muted">Sign approved requests and keep an eye on the whole system.</p>
    </div>
</div>

<div class="stats">
    <a class="stat" href="<?= e(url('admin/requests?status=approved')) ?>"><span class="stat-num"><?= (int) $counts['approved'] ?></span><span class="stat-label">Waiting for your signature</span></a>
    <div class="stat"><span class="stat-num"><?= (int) $requestsMonth ?></span><span class="stat-label">Requests this month</span></div>
    <div class="stat"><span class="stat-num"><?= e(money($feesMonth)) ?></span><span class="stat-label">Fees collected this month</span></div>
    <a class="stat" href="<?= e(url('admin/staff')) ?>"><span class="stat-num"><?= (int) $staffCount ?></span><span class="stat-label">Staff accounts</span></a>
</div>

<section class="card">
    <div class="card-head">
        <h2>Requests waiting for your signature</h2>
        <a href="<?= e(url('admin/requests')) ?>">View all</a>
    </div>
    <?php if (!$awaiting): ?>
        <p class="empty">Nothing to sign right now.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Resident</th><th>Document</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($awaiting as $r): ?>
                <tr>
                    <td><?= (int) $r['request_id'] ?></td>
                    <td><?= e($r['resident_name']) ?></td>
                    <td><?= e($r['document_name']) ?></td>
                    <td><?= e(fdate($r['created_at'])) ?></td>
                    <td>
                        <a class="btn btn-sm" href="<?= e(url('admin/requests/' . $r['request_id'])) ?>">View</a>
                        <form method="post" action="<?= e(url('admin/requests/' . $r['request_id'] . '/sign?return=list')) ?>" class="inline">
                            <?= csrf_field() ?><button class="btn btn-sm btn-primary" type="submit">Sign</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>

<div class="stats">
    <div class="stat"><span class="stat-num"><?= (int) $counts['pending'] ?></span><span class="stat-label">Pending review</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $counts['signed'] ?></span><span class="stat-label">Signed, not yet released</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $counts['released'] ?></span><span class="stat-label">Released</span></div>
    <div class="stat"><span class="stat-num"><?= (int) ($counts['rejected'] + $counts['cancelled']) ?></span><span class="stat-label">Rejected / cancelled</span></div>
</div>
