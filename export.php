<?php
require 'config.php';

function parseDateParam(string $key, string $fallback): string {
    $v = $_GET[$key] ?? $fallback;
    if (!is_string($v)) return $fallback;
    $v = trim($v);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) return $fallback;
    return $v;
}

function clampRange(string $from, string $to): array {
    if ($from > $to) { $tmp = $from; $from = $to; $to = $tmp; }
    $fromTs = strtotime($from);
    $toTs   = strtotime($to);
    if ($fromTs === false || $toTs === false) return [$from, $to];
    $maxDays = 740;
    if (($toTs - $fromTs) > ($maxDays * 86400)) {
        $to = date('Y-m-d', $fromTs + ($maxDays * 86400));
    }
    return [$from, $to];
}

$today = date('Y-m-d');
$from = parseDateParam('from', $today);
$to   = parseDateParam('to', $today);
[$from, $to] = clampRange($from, $to);

$type = $_GET['type'] ?? 'csv';
if (!in_array($type, ['csv', 'print'], true)) $type = 'csv';

$dailyStmt = $pdo->prepare("
    SELECT
        ds.sale_date AS sale_date,
        SUM(ds.quantity * p.price) AS revenue,
        SUM(CASE WHEN p.category = 'tea' THEN ds.quantity ELSE 0 END) AS tea_qty,
        SUM(CASE WHEN p.category = 'cigarette' THEN ds.quantity ELSE 0 END) AS cigarette_qty
    FROM daily_sales ds
    JOIN products p ON p.id = ds.product_id
    WHERE ds.sale_date BETWEEN ? AND ?
    GROUP BY ds.sale_date
    ORDER BY ds.sale_date
");
$dailyStmt->execute([$from, $to]);
$days = $dailyStmt->fetchAll();

$prodStmt = $pdo->prepare("
    SELECT
        p.name, p.category, p.price,
        COALESCE(SUM(ds.quantity), 0) AS qty,
        COALESCE(SUM(ds.quantity * p.price), 0) AS revenue
    FROM products p
    LEFT JOIN daily_sales ds
        ON ds.product_id = p.id
       AND ds.sale_date BETWEEN ? AND ?
    GROUP BY p.id
    ORDER BY p.category, p.sort_order
");
$prodStmt->execute([$from, $to]);
$products = $prodStmt->fetchAll();

if ($type === 'csv') {
    $filename = "upsarpanch_reports_{$from}_to_{$to}.csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ["Upsarpanch Tea Shop - Reports ($from to $to)"]);
    fputcsv($out, []);

    fputcsv($out, ['Daily Totals']);
    fputcsv($out, ['Date', 'Tea Qty', 'Cigarette Qty', 'Revenue']);
    foreach ($days as $r) {
        fputcsv($out, [
            $r['sale_date'],
            (int)($r['tea_qty'] ?? 0),
            (int)($r['cigarette_qty'] ?? 0),
            (float)($r['revenue'] ?? 0),
        ]);
    }
    fputcsv($out, []);

    fputcsv($out, ['Product Totals']);
    fputcsv($out, ['Category', 'Item', 'Price', 'Qty', 'Revenue']);
    foreach ($products as $p) {
        fputcsv($out, [
            $p['category'],
            $p['name'],
            (float)($p['price'] ?? 0),
            (int)($p['qty'] ?? 0),
            (float)($p['revenue'] ?? 0),
        ]);
    }

    fclose($out);
    exit;
}

// Print-friendly page (users can Save as PDF from browser)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports (<?= htmlspecialchars($from) ?> to <?= htmlspecialchars($to) ?>)</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: white !important; }
    }
  </style>
</head>
<body class="bg-amber-50 min-h-screen p-4">
  <div class="max-w-[900px] mx-auto">
    <div class="flex items-center justify-between gap-3 mb-4 no-print">
      <a href="reports.php" class="px-4 py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold">← Back</a>
      <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-amber-700 text-white font-semibold">Print / Save PDF</button>
    </div>

    <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-4 mb-4">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-amber-900 font-black text-xl">Upsarpanch Tea Shop</p>
          <p class="text-amber-600 text-sm font-semibold">Reports: <?= htmlspecialchars($from) ?> → <?= htmlspecialchars($to) ?></p>
        </div>
        <div class="text-right text-xs text-gray-500">
          Generated at <?= date('Y-m-d H:i') ?>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-amber-100 shadow-sm overflow-hidden mb-4">
      <div class="px-4 py-3 bg-gradient-to-r from-amber-50 to-orange-50">
        <p class="font-bold text-amber-900">Daily Totals</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-amber-50 text-amber-700">
            <tr>
              <th class="text-left px-4 py-2">Date</th>
              <th class="text-right px-4 py-2">Tea Qty</th>
              <th class="text-right px-4 py-2">Cig Qty</th>
              <th class="text-right px-4 py-2">Revenue</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($days as $r): ?>
              <tr class="border-t border-amber-100/60">
                <td class="px-4 py-2 text-gray-800"><?= htmlspecialchars($r['sale_date']) ?></td>
                <td class="px-4 py-2 text-right font-semibold"><?= (int)($r['tea_qty'] ?? 0) ?></td>
                <td class="px-4 py-2 text-right font-semibold"><?= (int)($r['cigarette_qty'] ?? 0) ?></td>
                <td class="px-4 py-2 text-right font-bold text-gray-900">₹<?= number_format((float)($r['revenue'] ?? 0), 0) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!count($days)): ?>
              <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No data in this range.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-amber-100 shadow-sm overflow-hidden">
      <div class="px-4 py-3 bg-gradient-to-r from-gray-50 to-slate-50">
        <p class="font-bold text-gray-800">Product Totals</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-gray-600">
            <tr>
              <th class="text-left px-4 py-2">Category</th>
              <th class="text-left px-4 py-2">Item</th>
              <th class="text-right px-4 py-2">Price</th>
              <th class="text-right px-4 py-2">Qty</th>
              <th class="text-right px-4 py-2">Revenue</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $p): ?>
              <tr class="border-t border-gray-100">
                <td class="px-4 py-2 text-gray-600"><?= htmlspecialchars($p['category']) ?></td>
                <td class="px-4 py-2 text-gray-800 font-semibold"><?= htmlspecialchars($p['name']) ?></td>
                <td class="px-4 py-2 text-right text-gray-600">₹<?= number_format((float)($p['price'] ?? 0), 0) ?></td>
                <td class="px-4 py-2 text-right font-semibold"><?= (int)($p['qty'] ?? 0) ?></td>
                <td class="px-4 py-2 text-right font-bold text-gray-900">₹<?= number_format((float)($p['revenue'] ?? 0), 0) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>

