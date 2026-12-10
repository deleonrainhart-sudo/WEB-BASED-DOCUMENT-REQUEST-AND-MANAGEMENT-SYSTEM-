<?php
/**
 * Pagination links. Needs $page, $perPage, $total. Keeps the current search/filter in the URL.
 */
$pages = (int) ceil($total / max(1, $perPage));
if ($pages <= 1) {
    return;
}
$query = $_GET;
unset($query['page']);
$link = static fn(int $p): string => '?' . http_build_query($query + ['page' => $p]);
?>
<nav class="pagination" aria-label="Pages">
    <?php if ($page > 1): ?><a href="<?= e($link($page - 1)) ?>">&laquo; Previous</a><?php endif; ?>
    <span>Page <?= (int) $page ?> of <?= (int) $pages ?> &middot; <?= (int) $total ?> records</span>
    <?php if ($page < $pages): ?><a href="<?= e($link($page + 1)) ?>">Next &raquo;</a><?php endif; ?>
</nav>
