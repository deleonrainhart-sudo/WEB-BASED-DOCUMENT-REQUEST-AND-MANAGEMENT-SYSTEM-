<?php \App\Core\View::setTitle('Document types and fees'); ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Document types and fees</p>
        <h1>Documents the barangay issues</h1>
    </div>
</div>

<div class="grid-2 grid-form-first">
    <section class="card">
        <h2>Add a document type</h2>
        <form method="post" action="<?= e(url('admin/document-types')) ?>">
            <?= csrf_field() ?>
            <label>Name
                <input type="text" name="name" value="<?= old('name') ?>" maxlength="100" required>
            </label>
            <label>Fee in pesos (0 for free)
                <input type="number" name="fee" step="0.01" min="0" value="<?= old('fee', '0') ?>" required>
            </label>
            <label>Requirements residents must upload
                <textarea name="requirements" rows="3" maxlength="1000" required><?= old('requirements') ?></textarea>
            </label>
            <button class="btn btn-primary" type="submit">Add document type</button>
        </form>
    </section>

    <section class="card">
        <h2>Current document types</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Name</th><th>Fee</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($types as $t): ?>
                <tr>
                    <td><strong><?= e($t['name']) ?></strong><br><small class="muted"><?= e($t['requirements']) ?></small></td>
                    <td><?= $t['fee'] > 0 ? e(money($t['fee'])) : 'Free' ?></td>
                    <td><?= (int) $t['is_active'] === 1 ? '<span class="badge badge-released">Active</span>' : '<span class="badge badge-cancelled">Inactive</span>' ?></td>
                    <td>
                        <a href="<?= e(url('admin/document-types/' . $t['document_type_id'])) ?>">Edit</a>
                        <form method="post" action="<?= e(url('admin/document-types/' . $t['document_type_id'] . '/toggle')) ?>" class="inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm" type="submit"><?= (int) $t['is_active'] === 1 ? 'Deactivate' : 'Activate' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
</div>
