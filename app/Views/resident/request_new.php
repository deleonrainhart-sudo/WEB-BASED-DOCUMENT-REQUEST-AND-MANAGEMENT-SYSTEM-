<?php \App\Core\View::setTitle('New request'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Submit a request</p>
        <h1>New document request</h1>
    </div>
</div>

<?php if ($user['verification_status'] !== 'verified'): ?>
    <div class="alert alert-info">Your account must be verified by barangay staff before you can submit a request.
        <a href="<?= e(url('resident')) ?>">Back to home</a></div>
<?php else: ?>
<section class="card narrow-form">
    <form method="post" action="<?= e(url('resident/requests')) ?>" enctype="multipart/form-data" id="request-form">
        <?= csrf_field() ?>
        <label>Document
            <select name="document_type_id" id="document-type" required>
                <option value="">Choose a document...</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= (int) $t['document_type_id'] ?>"
                            data-fee="<?= e($t['fee'] > 0 ? money($t['fee']) : 'Free') ?>"
                            data-requirements="<?= e($t['requirements']) ?>"
                            <?= old('document_type_id') == $t['document_type_id'] ? 'selected' : '' ?>>
                        <?= e($t['name']) ?> (<?= $t['fee'] > 0 ? e(money($t['fee'])) : 'Free' ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="hint" id="type-hint" hidden>
            <strong>Fee:</strong> <span id="hint-fee"></span><br>
            <strong>Requirements:</strong> <span id="hint-req"></span>
        </div>
        <label>Purpose
            <input type="text" name="purpose" value="<?= old('purpose') ?>" maxlength="255" placeholder="e.g. Employment, school enrollment" required>
        </label>
        <label>Upload your requirements (JPG, PNG or PDF, up to 3 files, 2 MB each)
            <input type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.pdf" multiple required>
        </label>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Submit request</button>
            <a class="btn btn-ghost" href="<?= e(url('resident/requests')) ?>">Cancel</a>
        </div>
    </form>
</section>
<?php endif; ?>
