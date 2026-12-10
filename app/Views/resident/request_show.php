<?php \App\Core\View::setTitle('Request #' . (int) $request['request_id']); ?>
<div class="page-head">
    <div>
        <p class="eyebrow"><a href="<?= e(url('resident/requests')) ?>">&larr; My requests</a></p>
        <h1>Request #<?= (int) $request['request_id'] ?></h1>
    </div>
    <?php if ($request['status'] === 'pending'): ?>
        <form method="post" action="<?= e(url('resident/requests/' . $request['request_id'] . '/cancel')) ?>" data-confirm="Cancel this request?">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit">Cancel request</button>
        </form>
    <?php endif; ?>
</div>

<?php if (in_array($request['status'], ['approved', 'signed'], true) && $request['pickup_date']): ?>
    <div class="alert alert-success"><strong>Pickup schedule:</strong> your document is scheduled for pickup on <?= e(fdate($request['pickup_date'], 'l, F d, Y')) ?>.</div>
<?php elseif ($request['status'] === 'released'): ?>
    <div class="alert alert-success"><strong>Released.</strong> Your document was released<?= $request['pickup_date'] ? ' on ' . e(fdate($request['pickup_date'])) : '' ?>.</div>
<?php endif; ?>

<?php \App\Core\View::partial('request_detail', compact('request', 'attachments', 'logs')); ?>
