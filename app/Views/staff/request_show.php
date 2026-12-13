<?php
\App\Core\View::setTitle('Request #' . (int) $request['request_id']);
$id      = (int) $request['request_id'];
$status  = $request['status'];
$isFree  = (float) $request['document_fee'] <= 0;
$paid    = $request['payment_id'] !== null;
?>
<div class="page-head">
    <div>
        <p class="eyebrow"><a href="<?= e(url('staff/requests')) ?>">&larr; All requests</a></p>
        <h1>Request #<?= $id ?></h1>
    </div>
    <?php if (in_array($status, ['signed', 'released'], true)): ?>
        <a class="btn" href="<?= e(url('staff/requests/' . $id . '/print')) ?>" target="_blank" rel="noopener">Print document</a>
    <?php endif; ?>
</div>

<?php \App\Core\View::partial('request_detail', compact('request', 'attachments', 'logs')); ?>

<section class="card">
    <h2>Staff actions</h2>

    <?php if ($status === 'pending'): ?>
        <div class="action-block">
            <h3>1. Review the requirements</h3>
            <p class="muted">Open the uploaded files above, then approve or reject the request.</p>
            <div class="actions">
                <form method="post" action="<?= e(url('staff/requests/' . $id . '/approve')) ?>" class="inline">
                    <?= csrf_field() ?><button class="btn btn-primary" type="submit">Approve request</button>
                </form>
                <form method="post" action="<?= e(url('staff/requests/' . $id . '/reject')) ?>" class="inline reject-form">
                    <?= csrf_field() ?>
                    <input type="text" name="reject_reason" placeholder="Reason for rejecting (required)" maxlength="255" required>
                    <button class="btn btn-danger" type="submit">Reject</button>
                </form>
            </div>
        </div>
    <?php elseif ($status === 'approved'): ?>
        <div class="alert alert-info">Approved. Waiting for the administrator (barangay captain) to sign this request. You can already record the payment and set a pickup date.</div>
    <?php elseif ($status === 'rejected'): ?>
        <div class="undo-box">
            <strong>Rejected by mistake?</strong>
            <p class="muted">You can restore this request to Pending so it can be reviewed again. The change is saved in the request log.</p>
            <form method="post" action="<?= e(url('staff/requests/' . $id . '/undo-reject')) ?>" class="inline" data-confirm="Restore this request to Pending?">
                <?= csrf_field() ?><button class="btn btn-primary" type="submit">Undo rejection</button>
            </form>
        </div>
    <?php elseif ($status === 'cancelled'): ?>
        <p class="muted">This request is closed (<?= e(status_label($status)) ?>). No further action is possible.</p>
    <?php endif; ?>

    <?php if (in_array($status, ['approved', 'signed'], true)): ?>
        <div class="action-block">
            <h3>Payment</h3>
            <?php if ($isFree): ?>
                <p class="muted">This document is free. No payment is needed.</p>
            <?php elseif ($paid): ?>
                <p><span class="badge badge-released">Paid</span> <?= e(money($request['paid_amount'])) ?> &middot; OR# <?= e($request['receipt_no']) ?></p>
            <?php else: ?>
                <form method="post" action="<?= e(url('staff/requests/' . $id . '/payment')) ?>" class="inline-form">
                    <?= csrf_field() ?>
                    <label>Amount (fee <?= e(money($request['document_fee'])) ?>)
                        <input type="number" name="amount" step="0.01" min="<?= e($request['document_fee']) ?>" value="<?= e(number_format((float) $request['document_fee'], 2, '.', '')) ?>" required>
                    </label>
                    <label>Official receipt no.
                        <input type="text" name="receipt_no" maxlength="50" placeholder="OR-0001" required>
                    </label>
                    <button class="btn btn-primary" type="submit">Record payment</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="action-block">
            <h3>Pickup schedule</h3>
            <form method="post" action="<?= e(url('staff/requests/' . $id . '/pickup')) ?>" class="inline-form">
                <?= csrf_field() ?>
                <label>Pickup date
                    <input type="date" name="pickup_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e($request['pickup_date'] ?? '') ?>" required>
                </label>
                <button class="btn" type="submit">Save pickup date</button>
            </form>
        </div>
    <?php endif; ?>

    <?php if ($status === 'signed'): ?>
        <div class="action-block">
            <h3>Print and release</h3>
            <p class="muted">Print the signed document, hand it to the resident, then mark it as released.</p>
            <div class="actions">
                <a class="btn" href="<?= e(url('staff/requests/' . $id . '/print')) ?>" target="_blank" rel="noopener">Print document</a>
                <?php if (!$isFree && !$paid): ?>
                    <span class="muted">Record the payment before releasing.</span>
                <?php else: ?>
                    <form method="post" action="<?= e(url('staff/requests/' . $id . '/release')) ?>" class="inline" data-confirm="Mark this document as released to the resident?">
                        <?= csrf_field() ?><button class="btn btn-primary" type="submit">Mark as released</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
