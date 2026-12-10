<?php \App\Core\View::setTitle('Request #' . (int) $request['request_id']); ?>
<div class="page-head">
    <div>
        <p class="eyebrow"><a href="<?= e(url('admin/requests')) ?>">&larr; Requests</a></p>
        <h1>Request #<?= (int) $request['request_id'] ?></h1>
    </div>
    <?php if ($request['status'] === 'approved'): ?>
        <form method="post" action="<?= e(url('admin/requests/' . $request['request_id'] . '/sign')) ?>" data-confirm="Sign this request?">
            <?= csrf_field() ?><button class="btn btn-primary" type="submit">Approve and sign</button>
        </form>
    <?php endif; ?>
</div>

<?php if ($request['status'] === 'pending'): ?>
    <div class="alert alert-info">This request is still waiting for staff to review the requirements. It can be signed after staff approves it.</div>
<?php endif; ?>

<?php \App\Core\View::partial('request_detail', compact('request', 'attachments', 'logs')); ?>
