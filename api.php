<?php
define('CONFIG_JSON_ERRORS', true);
require 'config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$today  = date('Y-m-d');

function parseDateParam(string $key, string $fallback): string {
    $v = $_GET[$key] ?? $fallback;
    if (!is_string($v)) return $fallback;
    $v = trim($v);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) return $fallback;
    return $v;
}

function clampRange(string $from, string $to): array {
    // Ensure from <= to; prevent absurd ranges (cap at ~2 years).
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

switch ($action) {

    // ── GET SALES ──────────────────────────────────────────────────────────
    case 'get_sales':
        $stmt = $pdo->prepare("
            SELECT p.id, p.name, p.category, p.price, p.sort_order,
                   COALESCE(ds.quantity, 0) AS quantity
            FROM products p
            LEFT JOIN daily_sales ds
                   ON ds.product_id = p.id AND ds.sale_date = ?
            ORDER BY p.category, p.sort_order
        ");
        $stmt->execute([$today]);
        echo json_encode($stmt->fetchAll());
        break;

    // ── UPDATE QTY ─────────────────────────────────────────────────────────
    case 'update_qty':
        $input      = json_decode(file_get_contents('php://input'), true);
        $product_id = (int)($input['product_id'] ?? 0);
        $delta      = (int)($input['delta']      ?? 0);

        if (!$product_id || !in_array($delta, [-1, 1], true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid parameters']);
            break;
        }

        $stmt = $pdo->prepare("
            INSERT INTO daily_sales (product_id, sale_date, quantity)
            VALUES (?, ?, GREATEST(0, ?))
            ON DUPLICATE KEY UPDATE
                quantity = GREATEST(0, quantity + ?)
        ");
        $stmt->execute([$product_id, $today, $delta, $delta]);

        $q = $pdo->prepare("
            SELECT COALESCE(quantity, 0) AS quantity
            FROM daily_sales
            WHERE product_id = ? AND sale_date = ?
        ");
        $q->execute([$product_id, $today]);
        $row = $q->fetch();
        echo json_encode(['quantity' => (int)($row['quantity'] ?? 0)]);
        break;

    // ── RESET DAY ──────────────────────────────────────────────────────────
    case 'reset_day':
        $stmt = $pdo->prepare("
            UPDATE daily_sales SET quantity = 0 WHERE sale_date = ?
        ");
        $stmt->execute([$today]);
        echo json_encode(['ok' => true]);
        break;

    // ── SAVE CIGARETTES ────────────────────────────────────────────────────
    case 'save_cigarettes':
        $items = json_decode(file_get_contents('php://input'), true);
        if (!is_array($items)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid payload']);
            break;
        }

        $pdo->beginTransaction();
        try {
            $submittedIds = [];

            foreach ($items as $item) {
                $name  = trim($item['name']  ?? '');
                $price = (float)($item['price'] ?? 0);
                $id    = isset($item['id']) && $item['id'] ? (int)$item['id'] : null;
                $sort_order = isset($item['sort_order']) ? (int)$item['sort_order'] : 0;

                if ($name === '' || $price <= 0) continue;

                if ($id) {
                    $stmt = $pdo->prepare("
                        UPDATE products SET name = ?, price = ?, sort_order = ?
                        WHERE id = ? AND category = 'cigarette'
                    ");
                    $stmt->execute([$name, $price, $sort_order, $id]);
                    $submittedIds[] = $id;
                } else {
                    if ($sort_order <= 0) {
                        $sort_order = (int)$pdo->query("
                            SELECT COALESCE(MAX(sort_order), 0) + 1 FROM products
                            WHERE category = 'cigarette'
                        ")->fetchColumn();
                    }
                    $stmt = $pdo->prepare("
                        INSERT INTO products (name, category, price, sort_order)
                        VALUES (?, 'cigarette', ?, ?)
                    ");
                    $stmt->execute([$name, $price, $sort_order]);
                    $submittedIds[] = (int)$pdo->lastInsertId();
                }
            }

            if (count($submittedIds)) {
                $placeholders = implode(',', array_fill(0, count($submittedIds), '?'));
                $stmt = $pdo->prepare("
                    DELETE FROM products
                    WHERE category = 'cigarette' AND id NOT IN ($placeholders)
                ");
                $stmt->execute($submittedIds);
            } else {
                $pdo->exec("DELETE FROM products WHERE category = 'cigarette'");
            }

            $pdo->commit();
            echo json_encode(['ok' => true]);
        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    // ── REPORTS: DAILY TOTALS (DATE RANGE) ─────────────────────────────────
    case 'get_daily_totals':
        $from = parseDateParam('from', $today);
        $to   = parseDateParam('to', $today);
        [$from, $to] = clampRange($from, $to);

        $stmt = $pdo->prepare("
            SELECT
                ds.sale_date AS sale_date,
                SUM(ds.quantity * p.price) AS revenue,
                SUM(CASE WHEN p.category = 'tea' THEN ds.quantity ELSE 0 END) AS tea_qty,
                SUM(CASE WHEN p.category = 'cigarette' THEN ds.quantity ELSE 0 END) AS cigarette_qty,
                SUM(CASE WHEN p.category = 'tea' THEN ds.quantity * p.price ELSE 0 END) AS tea_revenue,
                SUM(CASE WHEN p.category = 'cigarette' THEN ds.quantity * p.price ELSE 0 END) AS cigarette_revenue
            FROM daily_sales ds
            JOIN products p ON p.id = ds.product_id
            WHERE ds.sale_date BETWEEN ? AND ?
            GROUP BY ds.sale_date
            ORDER BY ds.sale_date
        ");
        $stmt->execute([$from, $to]);
        echo json_encode([
            'from' => $from,
            'to' => $to,
            'rows' => $stmt->fetchAll()
        ]);
        break;

    // ── REPORTS: PRODUCT TOTALS (DATE RANGE) ───────────────────────────────
    case 'get_product_totals':
        $from = parseDateParam('from', $today);
        $to   = parseDateParam('to', $today);
        [$from, $to] = clampRange($from, $to);

        $stmt = $pdo->prepare("
            SELECT
                p.id, p.name, p.category, p.price, p.sort_order,
                COALESCE(SUM(ds.quantity), 0) AS qty,
                COALESCE(SUM(ds.quantity * p.price), 0) AS revenue
            FROM products p
            LEFT JOIN daily_sales ds
                ON ds.product_id = p.id
               AND ds.sale_date BETWEEN ? AND ?
            GROUP BY p.id
            ORDER BY p.category, p.sort_order
        ");
        $stmt->execute([$from, $to]);
        echo json_encode([
            'from' => $from,
            'to' => $to,
            'rows' => $stmt->fetchAll()
        ]);
        break;

    // ── INSIGHTS / SUGGESTIONS (DATE RANGE) ─────────────────────────────────
    case 'get_suggestions':
        $from = parseDateParam('from', $today);
        $to   = parseDateParam('to', $today);
        [$from, $to] = clampRange($from, $to);

        $sumStmt = $pdo->prepare("
            SELECT
                COALESCE(SUM(ds.quantity * p.price), 0) AS revenue,
                COALESCE(SUM(CASE WHEN p.category='tea' THEN ds.quantity ELSE 0 END), 0) AS tea_qty,
                COALESCE(SUM(CASE WHEN p.category='cigarette' THEN ds.quantity ELSE 0 END), 0) AS cigarette_qty
            FROM daily_sales ds
            JOIN products p ON p.id = ds.product_id
            WHERE ds.sale_date BETWEEN ? AND ?
        ");
        $sumStmt->execute([$from, $to]);
        $cur = $sumStmt->fetch() ?: ['revenue' => 0, 'tea_qty' => 0, 'cigarette_qty' => 0];

        $topStmt = $pdo->prepare("
            SELECT
                p.id, p.name, p.category,
                COALESCE(SUM(ds.quantity), 0) AS qty,
                COALESCE(SUM(ds.quantity * p.price), 0) AS revenue
            FROM products p
            LEFT JOIN daily_sales ds
                ON ds.product_id = p.id
               AND ds.sale_date BETWEEN ? AND ?
            GROUP BY p.id
            HAVING revenue > 0 OR qty > 0
            ORDER BY revenue DESC, qty DESC
            LIMIT 5
        ");
        $topStmt->execute([$from, $to]);
        $top = $topStmt->fetchAll();

        // Compare against previous period of equal length.
        $fromTs = strtotime($from);
        $toTs   = strtotime($to);
        $days   = 0;
        if ($fromTs !== false && $toTs !== false) {
            $days = (int)floor(($toTs - $fromTs) / 86400) + 1;
        }
        if ($days <= 0) $days = 1;
        $prevTo   = date('Y-m-d', strtotime("$from -1 day"));
        $prevFrom = date('Y-m-d', strtotime("$prevTo -" . ($days - 1) . " day"));

        $sumStmt->execute([$prevFrom, $prevTo]);
        $prev = $sumStmt->fetch() ?: ['revenue' => 0, 'tea_qty' => 0, 'cigarette_qty' => 0];

        $curRev  = (float)($cur['revenue'] ?? 0);
        $prevRev = (float)($prev['revenue'] ?? 0);
        $delta   = $curRev - $prevRev;
        $pct     = ($prevRev > 0) ? (($delta / $prevRev) * 100.0) : null;

        $insights = [];
        $insights[] = "Total revenue ₹" . number_format($curRev, 0) . " from $from to $to.";

        if ($pct !== null) {
            $dir = $delta >= 0 ? 'up' : 'down';
            $insights[] = "Compared to the previous $days days, revenue is $dir ₹" . number_format(abs($delta), 0) . " (" . number_format(abs($pct), 1) . "%).";
        } elseif ($curRev > 0) {
            $insights[] = "No sales in the previous $days days to compare.";
        }

        if (count($top)) {
            $best = $top[0];
            $bestRev = (float)($best['revenue'] ?? 0);
            $share = ($curRev > 0) ? ($bestRev / $curRev) * 100.0 : 0;
            $insights[] = "Top item: " . $best['name'] . " (₹" . number_format($bestRev, 0) . ", " . number_format($share, 0) . "% share).";
            if ($share >= 55) {
                $insights[] = "Suggestion: This item drives most revenue—keep its stock and ingredients extra ready.";
            }
        } else {
            $insights[] = "Suggestion: No sales recorded in this range—try selecting a wider date range.";
        }

        $teaQty = (int)($cur['tea_qty'] ?? 0);
        $cigQty = (int)($cur['cigarette_qty'] ?? 0);
        if ($teaQty > 0 && $cigQty > 0) {
            if ($teaQty >= ($cigQty * 3)) {
                $insights[] = "Suggestion: Tea volume is much higher—consider prepping milk/tea leaves for peak hours.";
            } elseif ($cigQty >= ($teaQty * 2)) {
                $insights[] = "Suggestion: Cigarette volume is strong—keep top 2 brands visible at the counter.";
            }
        }

        echo json_encode([
            'from' => $from,
            'to' => $to,
            'compare_from' => $prevFrom,
            'compare_to' => $prevTo,
            'summary' => [
                'revenue' => (float)$curRev,
                'tea_qty' => $teaQty,
                'cigarette_qty' => $cigQty
            ],
            'top_items' => $top,
            'insights' => $insights
        ]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
