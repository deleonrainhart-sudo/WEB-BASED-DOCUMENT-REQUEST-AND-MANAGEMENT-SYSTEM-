<?php
/**
 * Printable certificate. Rendered WITHOUT the main layout so it prints cleanly on A4.
 * Needs: $request (joined request row), $captain (administrator user row or null).
 *
 * The wording follows the usual barangay clearance / certificate layout. The text for each
 * document type is chosen from the document name; unknown types use a generic certificate.
 */
use App\Core\Config;

$b       = Config::get('barangay');
$name    = strtoupper($request['resident_name']);
$age     = (int) date_diff(date_create($request['resident_birthdate']), date_create('today'))->y;
$docName = $request['document_name'];
$lower   = strtolower($docName);
$control = date('Y') . '-' . str_pad((string) $request['request_id'], 5, '0', STR_PAD_LEFT);
$issued  = date('jS \d\a\y \o\f F, Y');
$captainName = $captain['full_name'] ?? 'Punong Barangay';

if (str_contains($lower, 'business')) {
    $kind = 'business';
} elseif (str_contains($lower, 'id')  && str_contains($lower, 'barangay id')) {
    $kind = 'id';
} elseif (str_contains($lower, 'residency')) {
    $kind = 'residency';
} elseif (str_contains($lower, 'indigency')) {
    $kind = 'indigency';
} elseif (str_contains($lower, 'clearance')) {
    $kind = 'clearance';
} else {
    $kind = 'generic';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($docName) ?> - Request #<?= (int) $request['request_id'] ?></title>
    <style>
        @page { size: A4; margin: 18mm; }
        body { font-family: "Times New Roman", serif; color: #111; margin: 0; }
        .sheet { max-width: 720px; margin: 0 auto; padding: 24px; }
        .head { text-align: center; line-height: 1.35; border-bottom: 3px double #111; padding-bottom: 10px; margin-bottom: 22px; }
        .head .small { font-size: 14px; }
        .head .big { font-size: 20px; font-weight: bold; letter-spacing: .5px; }
        h1 { text-align: center; letter-spacing: 3px; font-size: 24px; margin: 18px 0 24px; text-transform: uppercase; }
        p { font-size: 16px; line-height: 1.8; text-align: justify; text-indent: 40px; margin: 0 0 14px; }
        .meta { font-size: 14px; margin-top: 30px; }
        .sign { margin-top: 70px; text-align: right; }
        .sign .line { display: inline-block; min-width: 260px; border-top: 1px solid #111; text-align: center; padding-top: 4px; font-weight: bold; text-transform: uppercase; }
        .sign small { display: block; font-weight: normal; text-transform: none; }
        .toolbar { max-width: 720px; margin: 16px auto; text-align: right; font-family: Arial, sans-serif; }
        .toolbar button { padding: 8px 16px; cursor: pointer; }
        .idcard { width: 340px; border: 2px solid #0f6e56; border-radius: 10px; padding: 14px; margin: 24px auto; font-family: Arial, sans-serif; }
        .idcard h2 { margin: 0 0 8px; font-size: 14px; text-align: center; color: #0f6e56; }
        .idcard dl { margin: 0; font-size: 13px; }
        .idcard dt { font-weight: bold; margin-top: 6px; }
        .idcard dd { margin: 0; }
        @media (max-width: 600px) {
            .sheet { padding: 12px; }
            .head .big { font-size: 17px; }
            h1 { font-size: 20px; letter-spacing: 2px; }
            p { font-size: 15px; text-indent: 20px; }
            .sign { margin-top: 40px; }
            .sign .line { min-width: 0; width: 100%; }
            .idcard { width: 100%; }
        }
        @media print { .toolbar { display: none; } .sheet { padding: 0; } }
    </style>
</head>
<body>
<div class="toolbar"><button onclick="window.print()">Print this document</button></div>
<div class="sheet">
    <div class="head">
        <?php if (is_file(ROOT_PATH . '/assets/img/seal.png')): ?>
            <img src="<?= e(asset('img/seal.png')) ?>" alt="Barangay seal" style="height:80px;float:left">
        <?php endif; ?>
        <div class="small"><?= e($b['country']) ?><br><?= e($b['province']) ?><br><?= e($b['city']) ?></div>
        <div class="big"><?= e(strtoupper($b['name'])) ?></div>
        <div class="small"><?= e($b['office']) ?></div>
    </div>

    <?php if ($kind === 'id'): ?>
        <h1>Barangay ID</h1>
        <div class="idcard">
            <h2><?= e(strtoupper($b['name'])) ?> &middot; BARANGAY ID</h2>
            <dl>
                <dt>Name</dt><dd><?= e($name) ?></dd>
                <dt>Address</dt><dd><?= e($request['resident_address']) ?></dd>
                <dt>Birthdate</dt><dd><?= e(fdate($request['resident_birthdate'], 'F d, Y')) ?></dd>
                <dt>ID No.</dt><dd><?= e($control) ?></dd>
                <dt>Date issued</dt><dd><?= e(date('F d, Y')) ?></dd>
            </dl>
        </div>
    <?php else: ?>
        <h1><?= e(
            ['clearance' => 'Barangay Clearance', 'residency' => 'Certificate of Residency', 'indigency' => 'Certificate of Indigency', 'business' => 'Barangay Business Clearance'][$kind] ?? $docName
        ) ?></h1>
        <p><strong>TO WHOM IT MAY CONCERN:</strong></p>
        <?php if ($kind === 'clearance'): ?>
            <p>This is to certify that <strong><?= e($name) ?></strong>, <?= $age ?> years old, of legal age, and a resident of <?= e($request['resident_address']) ?>, has no derogatory record on file in this barangay as of this date.</p>
            <p>This clearance is issued upon the request of the above-named person for <strong><?= e(strtoupper($request['purpose'])) ?></strong>.</p>
        <?php elseif ($kind === 'residency'): ?>
            <p>This is to certify that <strong><?= e($name) ?></strong>, <?= $age ?> years old, is a bona fide resident of <?= e($request['resident_address']) ?>.</p>
            <p>This certification is issued upon the request of the above-named person for <strong><?= e(strtoupper($request['purpose'])) ?></strong>.</p>
        <?php elseif ($kind === 'indigency'): ?>
            <p>This is to certify that <strong><?= e($name) ?></strong>, <?= $age ?> years old, a resident of <?= e($request['resident_address']) ?>, belongs to the indigent families of this barangay.</p>
            <p>This certification is issued upon the request of the above-named person for <strong><?= e(strtoupper($request['purpose'])) ?></strong>.</p>
        <?php elseif ($kind === 'business'): ?>
            <p>This is to certify that <strong><?= e($name) ?></strong>, a resident of <?= e($request['resident_address']) ?>, has no objection from this barangay to the conduct of business within its jurisdiction, subject to the existing ordinances.</p>
            <p>This clearance is issued upon the request of the above-named person for <strong><?= e(strtoupper($request['purpose'])) ?></strong>.</p>
        <?php else: ?>
            <p>This is to certify that <strong><?= e($name) ?></strong>, <?= $age ?> years old, of <?= e($request['resident_address']) ?>, requested a <?= e(strtolower($docName)) ?> for <strong><?= e(strtoupper($request['purpose'])) ?></strong>.</p>
        <?php endif; ?>
        <p>Issued this <?= e($issued) ?> at <?= e($b['name']) ?>, <?= e($b['city']) ?>, <?= e($b['province']) ?>.</p>
    <?php endif; ?>

    <div class="meta">
        Control No.: <?= e($control) ?><br>
        <?php if ($request['receipt_no']): ?>O.R. No.: <?= e($request['receipt_no']) ?> &middot; Amount paid: <?= e(money($request['paid_amount'])) ?><br><?php endif; ?>
    </div>

    <div class="sign">
        <span class="line"><?= e($captainName) ?><small>Punong Barangay</small></span>
    </div>
</div>
</body>
</html>
