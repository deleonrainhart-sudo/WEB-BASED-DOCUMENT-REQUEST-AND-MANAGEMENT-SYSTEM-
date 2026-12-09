<?php \App\Core\View::setTitle('Edit document type'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow"><a href="<?= e(url('admin/document-types')) ?>">&larr; Document types</a></p>
        <h1>Edit document type</h1>
    </div>
</div>
<section class="card narrow-form">
    <form method="post" action="<?= e(url('admin/document-types/' . $type['document_type_id'])) ?>">
        <?= csrf_field() ?>
        <label>Name
            <input type="text" name="name" value="<?= old('name', $type['name']) ?>" maxlength="100" required>
        </label>
        <label>Fee in pesos (0 for free)
            <input type="number" name="fee" step="0.01" min="0" value="<?= old('fee', $type['fee']) ?>" required>
        </label>
        <label>Requirements residents must upload
            <textarea name="requirements" rows="3" maxlength="1000" required><?= old('requirements', $type['requirements']) ?></textarea>
        </label>
        <button class="btn btn-primary" type="submit">Save changes</button>
    </form>
</section>
