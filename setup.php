<?php
// One-time installer to create tables + seed data.
// On cPanel/shared hosting, you typically CREATE the database/user in cPanel first,
// then set DB_* env vars (or `config.local.php`) and run this script once.

try {
    define('CONFIG_JSON_ERRORS', false);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
    require __DIR__ . '/config.php';
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Throwable $e) {
    http_response_code(500);
    echo "<h3 style='font-family:system-ui;color:#b91c1c'>Setup failed</h3>";
    echo "<pre style='white-space:pre-wrap;background:#fff1f2;border:1px solid #fecdd3;padding:12px;border-radius:8px;max-width:900px'>";
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo "</pre>";
    exit;
}

$pdo->exec("CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category ENUM('tea', 'cigarette') NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  sort_order INT DEFAULT 0
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS daily_sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  sale_date DATE NOT NULL,
  quantity INT DEFAULT 0,
  UNIQUE KEY unique_sale (product_id, sale_date),
  FOREIGN KEY (product_id) REFERENCES products(id)
)");

$count = $pdo->query("SELECT COUNT(*) FROM products WHERE category = 'tea'")->fetchColumn();
if ((int)$count === 0) {
    $pdo->exec("INSERT INTO products (name, category, price, sort_order) VALUES
        ('Small Chai',  'tea', 20, 1),
        ('Medium Chai', 'tea', 30, 2),
        ('Large Chai',  'tea', 40, 3)");
    echo "<p>✅ Seed data inserted.</p>";
} else {
    echo "<p>ℹ️ Products already exist — skipping seed.</p>";
}

echo "<p>✅ Database tables are ready.</p>";
echo "<p><a href='index.php' style='color:#b45309;font-weight:bold'>→ Open Tea Shop</a></p>";
