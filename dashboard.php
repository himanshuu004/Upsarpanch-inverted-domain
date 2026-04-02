<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Dashboard • Upsarpanch</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
  <style>
    * { -webkit-tap-highlight-color: transparent; }
    body { background: #fdf6ec; }
    .brand-name { font-family: 'Playfair Display', serif; }
  </style>
</head>
<body class="min-h-screen flex flex-col items-center pt-4 pb-10 px-3">
  <div class="w-full max-w-[900px]">
    <!-- Top Menu -->
    <div class="sticky top-0 z-30 -mx-3 px-3 pt-2 pb-3 bg-[#fdf6ec]/95 backdrop-blur">
      <div class="flex items-center gap-3 mb-3">
        <img src="logo.webp" alt="Upsarpanch logo" class="w-11 h-11 rounded-xl object-cover shadow-sm border border-amber-100">
        <div class="flex-1">
          <p class="brand-name text-2xl font-extrabold text-amber-900 leading-none tracking-wide">Upsarpanch</p>
          <p class="text-[11px] uppercase tracking-[0.22em] text-amber-600 font-semibold mt-0.5">Dashboard</p>
        </div>
        <a href="index.php" class="px-3 py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">Home</a>
      </div>

      <div class="grid grid-cols-3 gap-2">
        <a href="index.php" class="text-center py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">🏠 Home</a>
        <a href="reports.php" class="text-center py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">📄 Reports</a>
        <a href="dashboard.php" class="text-center py-2 rounded-xl bg-amber-900 text-white font-semibold text-sm">📊 Dashboard</a>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4 mb-3">
      <div class="flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[220px]">
          <p class="text-[11px] uppercase tracking-widest text-amber-600 font-semibold">Quick filters</p>
          <div class="flex flex-wrap gap-2 mt-2">
            <button class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 font-semibold text-sm" onclick="applyPreset('today')">Today</button>
            <button class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 font-semibold text-sm" onclick="applyPreset('yesterday')">Yesterday</button>
            <button class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 font-semibold text-sm" onclick="applyPreset('this_week')">This Week</button>
          </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-end w-full sm:w-auto">
          <div>
            <label class="text-[11px] uppercase tracking-widest text-gray-500 font-semibold">From</label>
            <input id="fromDate" type="date" class="mt-1 w-full sm:w-40 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
          </div>
          <div>
            <label class="text-[11px] uppercase tracking-widest text-gray-500 font-semibold">To</label>
            <input id="toDate" type="date" class="mt-1 w-full sm:w-40 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
          </div>
        </div>
        <div class="flex gap-2">
          <button onclick="refresh()" class="px-4 py-3 rounded-xl bg-amber-700 text-white font-semibold text-sm active:bg-amber-800">Apply</button>
        </div>
      </div>
    </div>

    <!-- KPIs -->
    <div class="grid md:grid-cols-4 gap-3 mb-3">
      <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-amber-600 font-semibold">Revenue</p>
        <p id="kpiRevenue" class="text-3xl font-black text-amber-900 mt-1">₹0</p>
        <p id="kpiCompare" class="text-xs text-amber-700 font-semibold mt-1"></p>
      </div>
      <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-amber-600 font-semibold">Tea qty</p>
        <p id="kpiTea" class="text-3xl font-black text-amber-900 mt-1">0</p>
      </div>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-gray-500 font-semibold">Cig qty</p>
        <p id="kpiCig" class="text-3xl font-black text-gray-800 mt-1">0</p>
      </div>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-gray-500 font-semibold">Top item</p>
        <p id="kpiTop" class="text-lg font-black text-gray-900 mt-2 leading-tight">—</p>
      </div>
    </div>

    <!-- Suggestions -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden mb-3">
      <div class="px-4 py-3 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center justify-between">
        <p class="font-bold text-amber-900">Automated Suggestions</p>
        <p id="rangeLabel" class="text-sm font-semibold text-amber-700"></p>
      </div>
      <div class="p-4">
        <ul id="suggestionsList" class="space-y-2 text-sm text-gray-800"></ul>
      </div>
    </div>

    <!-- Charts -->
    <div class="grid lg:grid-cols-2 gap-3 mb-3">
      <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4">
        <p class="font-bold text-amber-900 mb-2">Revenue Trend</p>
        <canvas id="chartRevenue" height="160"></canvas>
      </div>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <p class="font-bold text-gray-800 mb-2">Tea vs Cigarettes (Revenue)</p>
        <canvas id="chartSplit" height="160"></canvas>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4 mb-3">
      <p class="font-bold text-amber-900 mb-2">Daily Quantity (Tea vs Cigarettes)</p>
      <canvas id="chartQty" height="150"></canvas>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
      <p class="font-bold text-gray-800 mb-2">Top Products (Revenue)</p>
      <canvas id="chartTop" height="140"></canvas>
    </div>
  </div>

  <script>
    let chartRevenue, chartSplit, chartQty, chartTop;

    function fmtINR(n) { return '₹' + Number(n || 0).toFixed(0); }
    function ymd(d) {
      const z = (x) => String(x).padStart(2,'0');
      return d.getFullYear() + '-' + z(d.getMonth()+1) + '-' + z(d.getDate());
    }
    function startOfWeek(d) {
      const day = d.getDay();
      const diff = (day === 0 ? -6 : 1 - day);
      const x = new Date(d);
      x.setDate(d.getDate() + diff);
      x.setHours(0,0,0,0);
      return x;
    }
    function startOfMonth(d) {
      const x = new Date(d.getFullYear(), d.getMonth(), 1);
      x.setHours(0,0,0,0);
      return x;
    }

    function applyPreset(p) {
      const now = new Date();
      let from = new Date(now), to = new Date(now);
      from.setHours(0,0,0,0); to.setHours(0,0,0,0);
      if (p === 'today') { /* ok */ }
      if (p === 'yesterday') { from.setDate(from.getDate()-1); to.setDate(to.getDate()-1); }
      if (p === 'this_week') { from = startOfWeek(now); }
      document.getElementById('fromDate').value = ymd(from);
      document.getElementById('toDate').value = ymd(to);
      refresh();
    }

    function currentRange() {
      return {
        from: document.getElementById('fromDate').value,
        to: document.getElementById('toDate').value
      };
    }

    function setSuggestions(items) {
      const ul = document.getElementById('suggestionsList');
      ul.innerHTML = '';
      (items || []).forEach(t => {
        const li = document.createElement('li');
        li.className = 'flex gap-2';
        li.innerHTML = `<span class="mt-0.5">•</span><span>${t}</span>`;
        ul.appendChild(li);
      });
    }

    function upsertLineChart(ctx, labels, data) {
      if (chartRevenue) chartRevenue.destroy();
      chartRevenue = new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [{
            label: 'Revenue',
            data,
            borderColor: '#b45309',
            backgroundColor: 'rgba(245,158,11,0.2)',
            fill: true,
            tension: 0.25,
            pointRadius: 3
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: {
            y: {
              ticks: { callback: (v) => '₹' + v },
              grid: { color: 'rgba(180,83,9,0.12)' }
            },
            x: { grid: { display: false } }
          }
        }
      });
    }

    function upsertPieChart(ctx, teaRev, cigRev) {
      if (chartSplit) chartSplit.destroy();
      chartSplit = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Tea', 'Cigarettes'],
          datasets: [{
            data: [teaRev, cigRev],
            backgroundColor: ['#f59e0b', '#111827']
          }]
        },
        options: {
          plugins: { legend: { position: 'bottom' } }
        }
      });
    }

    function upsertBarChart(ctx, labels, data) {
      if (chartTop) chartTop.destroy();
      chartTop = new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Revenue',
            data,
            backgroundColor: labels.map((_, i) => i % 2 === 0 ? 'rgba(17,24,39,0.85)' : 'rgba(245,158,11,0.85)'),
            borderRadius: 10
          }]
        },
        options: {
          plugins: { legend: { display: false } },
          scales: {
            y: { ticks: { callback: (v) => '₹' + v } },
            x: { ticks: { maxRotation: 0, autoSkip: true } }
          }
        }
      });
    }

    function upsertQtyStacked(ctx, labels, teaQty, cigQty) {
      if (chartQty) chartQty.destroy();
      chartQty = new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [
            { label: 'Tea', data: teaQty, backgroundColor: 'rgba(245,158,11,0.85)', borderRadius: 8 },
            { label: 'Cigarettes', data: cigQty, backgroundColor: 'rgba(17,24,39,0.85)', borderRadius: 8 }
          ]
        },
        options: {
          plugins: { legend: { position: 'bottom' } },
          responsive: true,
          scales: {
            x: { stacked: true, grid: { display: false } },
            y: { stacked: true }
          }
        }
      });
    }

    async function refresh() {
      const { from, to } = currentRange();
      if (!from || !to) return;

      const [dailyRes, prodRes, sugRes] = await Promise.all([
        fetch(`api.php?action=get_daily_totals&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`).then(r => r.json()),
        fetch(`api.php?action=get_product_totals&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`).then(r => r.json()),
        fetch(`api.php?action=get_suggestions&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`).then(r => r.json())
      ]);

      document.getElementById('rangeLabel').textContent = `${sugRes.from} → ${sugRes.to}`;
      document.getElementById('kpiRevenue').textContent = fmtINR(sugRes.summary?.revenue || 0);
      document.getElementById('kpiTea').textContent = Number(sugRes.summary?.tea_qty || 0);
      document.getElementById('kpiCig').textContent = Number(sugRes.summary?.cigarette_qty || 0);
      setSuggestions(sugRes.insights || []);

      // Compare label
      const compare = document.getElementById('kpiCompare');
      if (sugRes.compare_from && sugRes.compare_to) {
        compare.textContent = `Compare: ${sugRes.compare_from} → ${sugRes.compare_to}`;
      } else {
        compare.textContent = '';
      }

      // Top KPI
      const top = (sugRes.top_items || [])[0];
      document.getElementById('kpiTop').textContent = top ? `${top.name} (${fmtINR(top.revenue)})` : '—';

      // Revenue trend
      const labels = (dailyRes.rows || []).map(r => r.sale_date);
      const series = (dailyRes.rows || []).map(r => Number(r.revenue || 0));
      upsertLineChart(document.getElementById('chartRevenue'), labels, series);

      // Split (revenue)
      const teaRev = (dailyRes.rows || []).reduce((a, r) => a + Number(r.tea_revenue || 0), 0);
      const cigRev = (dailyRes.rows || []).reduce((a, r) => a + Number(r.cigarette_revenue || 0), 0);
      upsertPieChart(document.getElementById('chartSplit'), teaRev, cigRev);

      // Quantity stacked
      const teaQty = (dailyRes.rows || []).map(r => Number(r.tea_qty || 0));
      const cigQty = (dailyRes.rows || []).map(r => Number(r.cigarette_qty || 0));
      upsertQtyStacked(document.getElementById('chartQty'), labels, teaQty, cigQty);

      // Top products
      const prods = (prodRes.rows || [])
        .map(p => ({ name: p.name, revenue: Number(p.revenue || 0) }))
        .filter(p => p.revenue > 0)
        .sort((a,b) => b.revenue - a.revenue)
        .slice(0, 10);
      upsertBarChart(
        document.getElementById('chartTop'),
        prods.map(p => p.name),
        prods.map(p => p.revenue)
      );
    }

    // Init: default this week
    (function init() {
      const now = new Date();
      document.getElementById('fromDate').value = ymd(startOfWeek(now));
      document.getElementById('toDate').value = ymd(now);
      refresh();
    })();
  </script>
</body>
</html>

