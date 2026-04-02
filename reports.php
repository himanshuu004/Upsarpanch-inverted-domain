<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Reports • Upsarpanch</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
  <style>
    * { -webkit-tap-highlight-color: transparent; }
    body { background: #fdf6ec; }
    .brand-name { font-family: 'Playfair Display', serif; }
  </style>
</head>
<body class="min-h-screen flex flex-col items-center pt-4 pb-8 px-3">
  <div class="w-full max-w-[900px]">
    <!-- Top Menu -->
    <div class="sticky top-0 z-30 -mx-3 px-3 pt-2 pb-3 bg-[#fdf6ec]/95 backdrop-blur">
      <div class="flex items-center gap-3 mb-3">
        <img src="logo.webp" alt="Upsarpanch logo" class="w-11 h-11 rounded-xl object-cover shadow-sm border border-amber-100">
        <div class="flex-1">
          <p class="brand-name text-2xl font-extrabold text-amber-900 leading-none tracking-wide">Upsarpanch</p>
          <p class="text-[11px] uppercase tracking-[0.22em] text-amber-600 font-semibold mt-0.5">Reports</p>
        </div>
        <a href="index.php" class="px-3 py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">Home</a>
      </div>

      <div class="grid grid-cols-3 gap-2">
        <a href="index.php" class="text-center py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">🏠 Home</a>
        <a href="reports.php" class="text-center py-2 rounded-xl bg-amber-900 text-white font-semibold text-sm">📄 Reports</a>
        <a href="dashboard.php" class="text-center py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">📊 Dashboard</a>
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
          <button onclick="loadAll()" class="px-4 py-3 rounded-xl bg-amber-700 text-white font-semibold text-sm active:bg-amber-800">Apply</button>
        </div>
      </div>
    </div>

    <!-- Export -->
    <div class="flex flex-wrap gap-2 mb-3">
      <a id="csvLink" class="px-4 py-3 rounded-xl bg-gray-900 text-white font-semibold text-sm" href="#">⬇️ Export Excel (CSV)</a>
      <a id="pdfLink" class="px-4 py-3 rounded-xl bg-white border border-gray-200 text-gray-800 font-semibold text-sm" href="#" target="_blank" rel="noreferrer">🖨️ Export PDF (Print)</a>
    </div>

    <!-- Summary -->
    <div class="grid md:grid-cols-3 gap-3 mb-3">
      <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-amber-600 font-semibold">Tea sold</p>
        <p id="sumTea" class="text-3xl font-black text-amber-900 mt-1">0</p>
      </div>
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-gray-500 font-semibold">Cigarettes sold</p>
        <p id="sumCig" class="text-3xl font-black text-gray-800 mt-1">0</p>
      </div>
      <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-4">
        <p class="text-[11px] uppercase tracking-widest text-amber-600 font-semibold">Revenue</p>
        <p id="sumRev" class="text-3xl font-black text-amber-900 mt-1">₹0</p>
      </div>
    </div>

    <!-- Daily table -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden mb-4">
      <div class="px-4 py-3 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center justify-between">
        <p class="font-bold text-amber-900">Daily History</p>
        <p id="rangeLabel" class="text-sm font-semibold text-amber-700"></p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-amber-50 text-amber-700">
            <tr>
              <th class="text-left px-4 py-2">Date</th>
              <th class="text-right px-4 py-2">Tea</th>
              <th class="text-right px-4 py-2">Cig</th>
              <th class="text-right px-4 py-2">Revenue</th>
            </tr>
          </thead>
          <tbody id="dailyBody"></tbody>
        </table>
      </div>
    </div>

    <!-- Product totals -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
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
          <tbody id="prodBody"></tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    function fmtINR(n) { return '₹' + Number(n || 0).toFixed(0); }
    function ymd(d) {
      const z = (x) => String(x).padStart(2,'0');
      return d.getFullYear() + '-' + z(d.getMonth()+1) + '-' + z(d.getDate());
    }
    function startOfWeek(d) {
      // Monday as start (India typical for business tracking)
      const day = d.getDay(); // 0 Sun - 6 Sat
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
      if (p === 'today') { /* already */ }
      if (p === 'yesterday') { from.setDate(from.getDate()-1); to.setDate(to.getDate()-1); }
      if (p === 'this_week') { from = startOfWeek(now); to = new Date(now); to.setHours(0,0,0,0); }
      document.getElementById('fromDate').value = ymd(from);
      document.getElementById('toDate').value = ymd(to);
      loadAll();
    }

    function currentRange() {
      const from = document.getElementById('fromDate').value;
      const to = document.getElementById('toDate').value;
      return { from, to };
    }

    function updateExportLinks(from, to) {
      document.getElementById('csvLink').href = `export.php?type=csv&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`;
      document.getElementById('pdfLink').href = `export.php?type=print&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`;
    }

    async function loadDaily(from, to) {
      const res = await fetch(`api.php?action=get_daily_totals&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`);
      const data = await res.json();
      const body = document.getElementById('dailyBody');
      body.innerHTML = '';

      let sumTea = 0, sumCig = 0, sumRev = 0;
      (data.rows || []).forEach(r => {
        const tea = Number(r.tea_qty || 0);
        const cig = Number(r.cigarette_qty || 0);
        const rev = Number(r.revenue || 0);
        sumTea += tea; sumCig += cig; sumRev += rev;
        const tr = document.createElement('tr');
        tr.className = 'border-t border-amber-100/60';
        tr.innerHTML = `
          <td class="px-4 py-2 text-gray-800">${r.sale_date}</td>
          <td class="px-4 py-2 text-right font-semibold">${tea}</td>
          <td class="px-4 py-2 text-right font-semibold">${cig}</td>
          <td class="px-4 py-2 text-right font-black text-gray-900">${fmtINR(rev)}</td>`;
        body.appendChild(tr);
      });

      if (!(data.rows || []).length) {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td colspan="4" class="px-4 py-6 text-center text-gray-500">No data in this range.</td>`;
        body.appendChild(tr);
      }

      document.getElementById('sumTea').textContent = sumTea;
      document.getElementById('sumCig').textContent = sumCig;
      document.getElementById('sumRev').textContent = fmtINR(sumRev);
      document.getElementById('rangeLabel').textContent = `${data.from} → ${data.to}`;
      updateExportLinks(data.from, data.to);

      return { from: data.from, to: data.to };
    }

    async function loadProducts(from, to) {
      const res = await fetch(`api.php?action=get_product_totals&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`);
      const data = await res.json();
      const body = document.getElementById('prodBody');
      body.innerHTML = '';
      (data.rows || []).forEach(p => {
        const tr = document.createElement('tr');
        tr.className = 'border-t border-gray-100';
        tr.innerHTML = `
          <td class="px-4 py-2 text-gray-600">${p.category}</td>
          <td class="px-4 py-2 text-gray-800 font-semibold">${p.name}</td>
          <td class="px-4 py-2 text-right text-gray-600">₹${Number(p.price || 0).toFixed(0)}</td>
          <td class="px-4 py-2 text-right font-semibold">${Number(p.qty || 0)}</td>
          <td class="px-4 py-2 text-right font-black text-gray-900">${fmtINR(p.revenue || 0)}</td>`;
        body.appendChild(tr);
      });
      return data;
    }

    async function loadAll() {
      const { from, to } = currentRange();
      if (!from || !to) return;
      const norm = await loadDaily(from, to);
      await loadProducts(norm.from, norm.to);
    }

    // Init: default today
    (function init() {
      const now = new Date();
      const t = ymd(now);
      document.getElementById('fromDate').value = t;
      document.getElementById('toDate').value = t;
      loadAll();
    })();
  </script>
</body>
</html>

