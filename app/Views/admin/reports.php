<?php
\App\Core\View::setTitle('Reports');
/** Draw a simple horizontal bar list. $items = [[label, value], ...] */
$bars = static function (array $items, callable $format): void {
    $max = 0;
    foreach ($items as [, $v]) { $max = max($max, (float) $v); }
    if ($max <= 0) { echo '<p class="empty">No data in this date range.</p>'; return; }
    echo '<ul class="bars">';
    foreach ($items as [$label, $v]) {
        $w = round(((float) $v / $max) * 100);
        echo '<li><span class="bar-label">' . e($label) . '</span><span class="bar"><span style="width:' . $w . '%"></span></span><span class="bar-value">' . e($format($v)) . '</span></li>';
    }
    echo '</ul>';
};
$monthLabel = static fn(string $ym): string => date('M Y', strtotime($ym . '-01'));
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Reports</p>
        <h1>Requests and fees</h1>
    </div>
</div>

<section class="card">
    <form method="get" class="filters">
        <label>From <input type="date" name="from" value="<?= e($from) ?>" required></label>
        <label>To <input type="date" name="to" value="<?= e($to) ?>" required></label>
        <button class="btn btn-sm btn-primary" type="submit">Apply date range</button>
    </form>
</section>

<div class="stats">
    <div class="stat"><span class="stat-num"><?= (int) $totalRequests ?></span><span class="stat-label">Requests in range</span></div>
    <div class="stat"><span class="stat-num"><?= e(money($totalFees)) ?></span><span class="stat-label">Total fees collected</span></div>
</div>

<div class="grid-2">
    <section class="card">
        <h2>Requests per document type</h2>
        <?php $bars(array_map(static fn($r) => [$r['name'], $r['total']], $perType), static fn($v) => (string) (int) $v); ?>
    </section>
    <section class="card">
        <h2>Requests per month</h2>
        <?php $bars(array_map(static fn($r) => [$monthLabel($r['month']), $r['total']], $perMonth), static fn($v) => (string) (int) $v); ?>
    </section>
    <section class="card">
        <h2>Fees collected per month</h2>
        <?php $bars(array_map(static fn($r) => [$monthLabel($r['month']), $r['total']], $feesPerMonth), static fn($v) => money($v)); ?>
    </section>
    <section class="card">
        <h2>Requests per status</h2>
        <?php $bars(array_map(static fn($r) => [status_label($r['status']), $r['total']], $perStatus), static fn($v) => (string) (int) $v); ?>
    </section>
</div>
