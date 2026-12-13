<?php
/**
 * Shared "request detail" block used by the resident, staff and admin pages.
 * Needs: $request, $attachments, $logs.
 */
?>
<div class="grid-2">
    <section class="card">
        <h2>Request #<?= (int) $request['request_id'] ?> <?= status_badge($request['status']) ?></h2>
        <dl class="details">
            <dt>Document</dt><dd><?= e($request['document_name']) ?> (<?= $request['document_fee'] > 0 ? e(money($request['document_fee'])) : 'Free' ?>)</dd>
            <dt>Resident</dt><dd><?= e($request['resident_name']) ?></dd>
            <dt>Address</dt><dd><?= e($request['resident_address']) ?></dd>
            <dt>Purpose</dt><dd><?= e($request['purpose']) ?></dd>
            <dt>Submitted</dt><dd><?= e(fdatetime($request['created_at'])) ?></dd>
            <?php if ($request['status'] === 'rejected'): ?>
                <dt>Reason for rejection</dt><dd class="text-danger"><?= e($request['reject_reason']) ?></dd>
            <?php endif; ?>
            <?php if ($request['payment_id'] !== null): ?>
                <dt>Payment</dt><dd><?= e(money($request['paid_amount'])) ?> &middot; OR# <?= e($request['receipt_no']) ?> &middot; <?= e(fdatetime($request['paid_at'])) ?></dd>
            <?php endif; ?>
            <dt>Pickup schedule</dt>
            <dd><?= $request['pickup_date'] ? '<strong>' . e(fdate($request['pickup_date'], 'l, M d, Y')) . '</strong>' : '<span class="muted">Not set yet</span>' ?></dd>
        </dl>

        <h3>Uploaded requirements</h3>
        <?php if (!$attachments): ?>
            <p class="muted">No files uploaded.</p>
        <?php else: ?>
            <ul class="files">
                <?php foreach ($attachments as $i => $file): ?>
                    <li><a href="<?= e(url('files/attachment/' . $file['attachment_id'])) ?>" target="_blank" rel="noopener">Attachment <?= $i + 1 ?> (<?= e(strtoupper(pathinfo($file['file_path'], PATHINFO_EXTENSION))) ?>)</a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2>Status history</h2>
        <ol class="timeline">
            <?php foreach ($logs as $log): ?>
                <li>
                    <?= status_badge($log['new_status']) ?><?= log_note($log['old_status'], $log['new_status']) ?>
                    <span class="muted"><?= e(fdatetime($log['changed_at'])) ?></span><br>
                    <small>by <?= e($log['changed_by_name']) ?> (<?= e($log['changed_by_role']) ?>)</small>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
</div>
