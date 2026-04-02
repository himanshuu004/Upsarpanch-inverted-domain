<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Upsarpanch</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<style>
  * { -webkit-tap-highlight-color: transparent; }
  body { background: #fdf6ec; }
  .brand-name { font-family: 'Playfair Display', serif; }

  .btn-count {
    width: 48px; height: 48px; min-width: 48px; min-height: 48px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 9999px;
    font-size: 1.5rem; font-weight: 700; line-height: 1;
    touch-action: manipulation; user-select: none;
    transition: transform 0.08s, opacity 0.08s;
  }
  .btn-count:active { transform: scale(0.88); opacity: 0.75; }

  .section-header { cursor: pointer; user-select: none; -webkit-user-select: none; }

  .breakdown-wrap {
    max-height: 0; overflow: hidden;
    transition: max-height 0.25s ease, opacity 0.2s ease;
    opacity: 0;
  }
  .breakdown-wrap.open {
    max-height: 600px; opacity: 1;
  }

  .chevron { transition: transform 0.25s ease; display: inline-block; }
  .chevron.open { transform: rotate(180deg); }

  @keyframes pop {
    0%   { transform: scale(1); }
    40%  { transform: scale(1.18); }
    100% { transform: scale(1); }
  }
  .qty-pop { animation: pop 0.18s ease; }

  /* ── WELCOME SPLASH ─────────────────────────────────────────── */
  #welcomeSplash {
    position: fixed; inset: 0; z-index: 9999;
    background: linear-gradient(160deg, #78350f 0%, #92400e 40%, #b45309 75%, #d97706 100%);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    overflow: hidden;
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  #welcomeSplash.hide {
    opacity: 0; transform: scale(1.08) translateY(-30px); pointer-events: none;
  }

  /* Radial glow behind logo */
  .splash-glow {
    position: absolute; width: 280px; height: 280px;
    background: radial-gradient(circle, rgba(251,191,36,0.35) 0%, transparent 70%);
    border-radius: 50%; animation: glowPulse 2.4s ease-in-out infinite;
  }
  @keyframes glowPulse {
    0%,100% { transform: scale(1); opacity: 0.7; }
    50%      { transform: scale(1.18); opacity: 1; }
  }

  /* Floating ring */
  .splash-ring {
    position: absolute; border-radius: 50%;
    border: 1.5px solid rgba(251,191,36,0.18);
    animation: ringExpand 2.8s ease-out infinite;
  }
  @keyframes ringExpand {
    0%   { transform: scale(0.6); opacity: 0.8; }
    100% { transform: scale(2.2); opacity: 0;   }
  }

  /* Logo */
  .splash-logo {
    position: relative; z-index: 2;
    width: 100px; height: 100px; border-radius: 24px;
    object-fit: cover;
    box-shadow: 0 0 0 4px rgba(251,191,36,0.35), 0 20px 50px rgba(0,0,0,0.4);
    animation: logoIn 0.7s cubic-bezier(0.34,1.56,0.64,1) 0.2s both;
  }
  @keyframes logoIn {
    from { transform: scale(0.3) rotate(-12deg); opacity: 0; }
    to   { transform: scale(1) rotate(0deg);     opacity: 1; }
  }

  /* Brand name */
  .splash-brand {
    font-family: 'Playfair Display', serif;
    font-size: 2.6rem; font-weight: 800; letter-spacing: 0.05em;
    color: #fef3c7; position: relative; z-index: 2;
    text-shadow: 0 2px 20px rgba(0,0,0,0.3);
    animation: brandIn 0.7s cubic-bezier(0.34,1.56,0.64,1) 0.55s both;
  }
  @keyframes brandIn {
    from { transform: translateY(28px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
  }

  /* Subtitle */
  .splash-sub {
    font-size: 0.7rem; letter-spacing: 0.3em; text-transform: uppercase;
    color: #fcd34d; font-weight: 600; position: relative; z-index: 2;
    animation: fadeUp 0.6s ease 0.9s both;
  }

  /* Tagline */
  .splash-tagline {
    font-size: 0.82rem; color: rgba(254,243,199,0.7); font-style: italic;
    position: relative; z-index: 2; margin-top: 6px;
    animation: fadeUp 0.6s ease 1.1s both;
  }

  @keyframes fadeUp {
    from { transform: translateY(16px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
  }

  /* Progress bar */
  .splash-bar-wrap {
    position: relative; z-index: 2; margin-top: 52px;
    width: 160px; height: 3px; border-radius: 99px;
    background: rgba(255,255,255,0.15); overflow: hidden;
  }
  .splash-bar {
    height: 100%; border-radius: 99px;
    background: linear-gradient(90deg, #fcd34d, #f59e0b);
    animation: barFill 2.2s cubic-bezier(0.4,0,0.2,1) 0.4s both;
  }
  @keyframes barFill {
    from { width: 0%; }
    to   { width: 100%; }
  }

  /* "Tap to continue" hint */
  .splash-hint {
    position: relative; z-index: 2; margin-top: 14px;
    font-size: 0.68rem; color: rgba(254,243,199,0.5); letter-spacing: 0.12em;
    animation: fadeUp 0.5s ease 1.4s both;
  }

  /* Floating steam particles */
  .steam { position: absolute; z-index: 1; bottom: 22%; }
  .steam span {
    display: inline-block; width: 6px; height: 6px; border-radius: 50%;
    background: rgba(255,255,255,0.15);
    animation: steamRise var(--dur, 3s) ease-in var(--delay, 0s) infinite;
    position: absolute;
  }
  @keyframes steamRise {
    0%   { transform: translateY(0) scale(1);   opacity: 0.6; }
    60%  { opacity: 0.3; }
    100% { transform: translateY(-180px) scale(2.5); opacity: 0; }
  }

  /* Gold sparkles */
  .sparkle {
    position: absolute; z-index: 1;
    width: 5px; height: 5px; border-radius: 50%;
    background: #fcd34d;
    animation: sparkleFly var(--sd, 3s) ease-in-out var(--ss, 0s) infinite;
  }
  @keyframes sparkleFly {
    0%   { transform: translate(0,0) scale(0); opacity: 1; }
    50%  { opacity: 0.8; }
    100% { transform: translate(var(--sx,40px), var(--sy,-80px)) scale(0); opacity: 0; }
  }

.drag-row.dragging {
  opacity: 0.45;
  transform: scale(0.98);
}

.drag-row.over {
  outline: 2px dashed #f59e0b;
  outline-offset: 2px;
}
</style>
</head>
<body class="min-h-screen flex flex-col items-center pt-4 pb-1 px-3">

<!-- ── WELCOME SPLASH (first visit only) ──────────────────────── -->
<div id="welcomeSplash" onclick="dismissSplash()">

  <!-- Glow + rings -->
  <div class="splash-glow"></div>
  <div class="splash-ring" style="width:260px;height:260px;animation-delay:0s"></div>
  <div class="splash-ring" style="width:260px;height:260px;animation-delay:0.9s"></div>
  <div class="splash-ring" style="width:260px;height:260px;animation-delay:1.8s"></div>

  <!-- Gold sparkles -->
  <div class="sparkle" style="left:18%;top:30%;--sd:2.6s;--ss:0.2s;--sx:-35px;--sy:-90px"></div>
  <div class="sparkle" style="left:75%;top:38%;--sd:3.1s;--ss:0.8s;--sx:30px;--sy:-70px"></div>
  <div class="sparkle" style="left:55%;top:70%;--sd:2.4s;--ss:0.4s;--sx:-20px;--sy:-100px"></div>
  <div class="sparkle" style="left:30%;top:62%;--sd:3.5s;--ss:1.1s;--sx:40px;--sy:-60px"></div>
  <div class="sparkle" style="left:82%;top:58%;--sd:2.8s;--ss:0.6s;--sx:-45px;--sy:-80px"></div>
  <div class="sparkle" style="left:12%;top:52%;--sd:3.2s;--ss:1.4s;--sx:25px;--sy:-110px"></div>

  <!-- Steam particles -->
  <div class="steam">
    <span style="left:-30px;--dur:3.2s;--delay:0s"></span>
    <span style="left:-10px;--dur:2.8s;--delay:0.6s"></span>
    <span style="left:10px; --dur:3.5s;--delay:1.1s"></span>
    <span style="left:30px; --dur:2.6s;--delay:0.3s"></span>
    <span style="left:50px; --dur:3.0s;--delay:0.9s"></span>
  </div>

  <!-- Logo -->
  <img src="logo.webp" alt="Upsarpanch" class="splash-logo mb-5">

  <!-- Brand -->
  <p class="splash-brand">Upsarpanch</p>
  <p class="splash-sub">Tea Shop</p>
  <p class="splash-tagline">Har ghoot mein garmahat ☕</p>

  <!-- Progress bar -->
  <div class="splash-bar-wrap"><div class="splash-bar"></div></div>
  <p class="splash-hint">TAP ANYWHERE TO CONTINUE</p>
</div>

<div class="w-full max-w-[420px]">
  <!-- ── MENU BAR ─────────────────────────────────────────────────── -->
  <div class="sticky top-0 z-30 -mx-3 px-3 pt-2 pb-3 bg-[#fdf6ec]/95 backdrop-blur">
    <div class="grid grid-cols-3 gap-2">
      <a href="index.php" class="text-center py-2 rounded-xl bg-amber-900 text-white font-semibold text-sm">🏠 Home</a>
      <a href="reports.php" class="text-center py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">📄 Reports</a>
      <a href="dashboard.php" class="text-center py-2 rounded-xl bg-white border border-amber-100 text-amber-900 font-semibold text-sm">📊 Dashboard</a>
    </div>
  </div>

  <!-- ── BRAND HEADER ──────────────────────────────────────────────── -->
  <div class="flex items-center gap-3 mb-3 px-1">
    <img src="logo.webp" alt="Upsarpanch logo" class="w-12 h-12 rounded-xl object-cover shadow-sm border border-amber-100">
    <div>
      <p class="brand-name text-3xl font-extrabold text-amber-900 leading-none tracking-wide">Upsarpanch</p>
      <p class="text-[11px] uppercase tracking-[0.22em] text-amber-600 font-semibold mt-0.5">Tea Shop</p>
    </div>
  </div>

  <!-- ── HEADER ──────────────────────────────────────────────────── -->
  <div class="flex items-center justify-between mb-4 px-1">
    <div>
      <p class="text-[10px] uppercase tracking-widest text-amber-600 font-semibold">Today</p>
      <p id="dateDisplay" class="text-base font-bold text-amber-900 leading-tight"></p>
    </div>
    <div class="text-right">
      <p id="clockDisplay" class="text-3xl font-mono font-black text-amber-800 leading-none"></p>
    </div>
  </div>

  <!-- ── TEA SECTION ─────────────────────────────────────────────── -->
  <div class="bg-white rounded-2xl shadow-sm border border-amber-100 mb-3 overflow-hidden">

    <div class="section-header flex items-center justify-between px-4 py-3 bg-gradient-to-r from-amber-50 to-orange-50"
         onclick="toggleSection('tea')">
      <div class="flex items-center gap-2">
        <span class="text-xl">🍵</span>
        <span class="font-bold text-amber-900 text-base">Tea</span>
        <span class="text-[11px] bg-amber-200 text-amber-800 rounded-full px-2 py-0.5 font-semibold"
              id="tea-badge">0 cups</span>
      </div>
      <div class="flex items-center gap-2">
        <span id="tea-section-rev" class="text-sm font-bold text-amber-700"></span>
        <span id="tea-chevron" class="chevron text-amber-500 text-xs">▼</span>
      </div>
    </div>

    <div id="tea-breakdown" class="breakdown-wrap bg-amber-50/60 border-b border-amber-100">
      <table class="w-full text-sm px-3">
        <thead>
          <tr class="text-[11px] text-amber-600 uppercase tracking-wide">
            <th class="text-left px-4 pt-2 pb-1">Item</th>
            <th class="text-right px-2 pt-2 pb-1">Price</th>
            <th class="text-right px-2 pt-2 pb-1">Qty</th>
            <th class="text-right px-4 pt-2 pb-1">Sub</th>
          </tr>
        </thead>
        <tbody id="tea-breakdown-body"></tbody>
        <tfoot id="tea-breakdown-foot" class="border-t border-amber-200 text-amber-900 font-bold"></tfoot>
      </table>
    </div>

    <div id="tea-products" class="divide-y divide-gray-50"></div>
  </div>

  <!-- ── CIGARETTES SECTION ───────────────────────────────────────── -->
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-4 overflow-hidden">

    <div class="section-header flex items-center justify-between px-4 py-3 bg-gradient-to-r from-gray-50 to-slate-50"
         onclick="toggleSection('cigarette')">
      <div class="flex items-center gap-2">
        <span class="text-xl">🚬</span>
        <span class="font-bold text-gray-800 text-base">Cigarettes</span>
        <span class="text-[11px] bg-gray-200 text-gray-600 rounded-full px-2 py-0.5 font-semibold"
              id="cigarette-badge">0 pcs</span>
      </div>
      <div class="flex items-center gap-2">
        <span id="cigarette-section-rev" class="text-sm font-bold text-gray-600"></span>
        <span id="cigarette-chevron" class="chevron text-gray-400 text-xs">▼</span>
      </div>
    </div>

    <div id="cigarette-breakdown" class="breakdown-wrap bg-gray-50/60 border-b border-gray-100">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-[11px] text-gray-500 uppercase tracking-wide">
            <th class="text-left px-4 pt-2 pb-1">Item</th>
            <th class="text-right px-2 pt-2 pb-1">Price</th>
            <th class="text-right px-2 pt-2 pb-1">Qty</th>
            <th class="text-right px-4 pt-2 pb-1">Sub</th>
          </tr>
        </thead>
        <tbody id="cigarette-breakdown-body"></tbody>
        <tfoot id="cigarette-breakdown-foot" class="border-t border-gray-200 text-gray-800 font-bold"></tfoot>
      </table>
    </div>

    <div id="cigarette-products" class="divide-y divide-gray-50"></div>
  </div>

  <!-- ── ACTION BUTTONS ──────────────────────────────────────────── -->
  <div class="flex gap-3 mb-24">
    <button onclick="resetDay()"
      class="flex-1 bg-red-50 text-red-600 border border-red-200 font-semibold rounded-xl py-3 text-sm active:bg-red-100 transition-colors">
      🔄 Reset Day
    </button>
    <button onclick="openCigModal()"
      class="flex-1 bg-gray-900 text-white font-semibold rounded-xl py-3 text-sm active:bg-gray-700 transition-colors">
      ✏️ Edit Cigarettes
    </button>
  </div>

</div><!-- /max-w container -->

<!-- ── FIXED SUMMARY BAR ───────────────────────────────────────── -->
<div class="fixed bottom-0 left-0 right-0 z-20">
  <div class="max-w-[420px] mx-auto">
    <div class="bg-amber-900 text-white rounded-t-2xl px-4 py-3 shadow-2xl">
      <div class="flex justify-between items-center">
        <div class="text-center">
          <p class="text-[10px] text-amber-400 uppercase tracking-wider font-medium">Tea</p>
          <p id="sum-tea" class="text-2xl font-black leading-tight">0</p>
          <p class="text-[10px] text-amber-400">cups</p>
        </div>
        <div class="w-px h-10 bg-amber-700"></div>
        <div class="text-center">
          <p class="text-[10px] text-amber-400 uppercase tracking-wider font-medium">Cigarettes</p>
          <p id="sum-cig" class="text-2xl font-black leading-tight">0</p>
          <p class="text-[10px] text-amber-400">pcs</p>
        </div>
        <div class="w-px h-10 bg-amber-700"></div>
        <div class="text-center">
          <p class="text-[10px] text-amber-400 uppercase tracking-wider font-medium">Revenue</p>
          <p id="sum-total" class="text-2xl font-black leading-tight">₹0</p>
          <p class="text-[10px] text-amber-400">today</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ── EDIT CIGARETTES MODAL ────────────────────────────────────── -->
<div id="cigModal"
  class="fixed inset-0 bg-black/60 z-50 flex items-end justify-center hidden"
  onclick="handleModalBackdrop(event)">
  <div class="bg-white w-full max-w-[420px] rounded-t-2xl shadow-2xl"
       style="max-height: 82vh; display: flex; flex-direction: column;">

    <div class="flex items-center justify-between px-4 pt-4 pb-3 border-b border-gray-100 flex-shrink-0">
      <h2 class="text-lg font-bold text-gray-800">Edit Cigarettes</h2>
      <button onclick="closeCigModal()"
        class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 text-xl font-bold hover:bg-gray-200">×</button>
    </div>

    <div class="overflow-y-auto flex-1 px-4 py-3">
      <div id="cigModalRows" class="space-y-2 mb-3"></div>
      <button onclick="addCigRow()"
        class="w-full py-3 border-2 border-dashed border-gray-200 text-gray-400 rounded-xl text-sm font-medium active:border-gray-300 transition-colors">
        + Add Brand
      </button>
    </div>

    <div class="flex gap-3 px-4 pb-5 pt-2 border-t border-gray-100 flex-shrink-0">
      <button onclick="closeCigModal()"
        class="flex-1 py-3 rounded-xl bg-gray-100 text-gray-600 font-semibold text-sm">Cancel</button>
      <button onclick="saveCigarettes()"
        class="flex-1 py-3 rounded-xl bg-amber-700 text-white font-semibold text-sm active:bg-amber-800">Save</button>
    </div>
  </div>
</div>

<!-- ── TOAST ──────────────────────────────────────────────────────── -->
<div id="toast"
  class="fixed top-4 left-1/2 -translate-x-1/2 z-50 bg-gray-900 text-white text-sm font-medium
         px-4 py-2 rounded-full shadow-lg opacity-0 transition-opacity duration-300 pointer-events-none">
</div>

<script>
// ── STATE ─────────────────────────────────────────────────────────
let products = [];
const sectionOpen = { tea: false, cigarette: false };
let draggedCigRow = null;

// ── CLOCK ─────────────────────────────────────────────────────────
function updateClock() {
  const now = new Date();
  document.getElementById('clockDisplay').textContent =
    now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', hour12: true });
  document.getElementById('dateDisplay').textContent =
    now.toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'short' });
}
updateClock();
setInterval(updateClock, 10000);

// ── LOAD SALES ────────────────────────────────────────────────────
async function loadSales() {
  try {
    const res = await fetch('api.php?action=get_sales');
    const raw = await res.json();
    products  = raw.map(normalizeProduct);
    renderAll();
  } catch (e) {
    showToast('⚠️ Failed to load data');
  }
}

// ── RENDER ALL ────────────────────────────────────────────────────
function renderAll() {
  renderCategory('tea');
  renderCategory('cigarette');
  updateSummary();
}

// ── RENDER CATEGORY ───────────────────────────────────────────────
function renderCategory(cat) {
  const items     = products.filter(p => p.category === cat);
  const container = document.getElementById(`${cat}-products`);
  const isTea     = cat === 'tea';

  const plusBg  = isTea ? 'bg-amber-600 text-white active:bg-amber-700'   : 'bg-gray-800 text-white active:bg-gray-700';
  const minusBg = isTea ? 'bg-amber-100 text-amber-700 active:bg-amber-200' : 'bg-gray-100 text-gray-700 active:bg-gray-200';

  container.innerHTML = '';
  items.forEach(p => {
    const row = document.createElement('div');
    row.className = 'flex items-center justify-between px-4 py-3';
    row.innerHTML = `
      <div class="flex-1 min-w-0 mr-3">
        <p class="font-semibold text-gray-800 leading-tight">${esc(p.name)}</p>
        <p class="text-xs text-gray-400 mt-0.5">₹${parseFloat(p.price).toFixed(2)}</p>
      </div>
      <div class="flex items-center gap-2.5">
        <button class="btn-count ${minusBg}"
                data-id="${p.id}" data-delta="-1"
                onpointerdown="handleCount(event)">−</button>
        <span id="qty-${p.id}"
              class="w-9 text-center font-black text-gray-800 text-xl tabular-nums select-none"
        >${p.quantity}</span>
        <button class="btn-count ${plusBg}"
                data-id="${p.id}" data-delta="1"
                onpointerdown="handleCount(event)">+</button>
      </div>`;
    container.appendChild(row);
  });

  renderBreakdown(cat);
}

// ── RENDER BREAKDOWN TABLE ────────────────────────────────────────
function renderBreakdown(cat) {
  const items  = products.filter(p => p.category === cat);
  const tbody  = document.getElementById(`${cat}-breakdown-body`);
  const tfoot  = document.getElementById(`${cat}-breakdown-foot`);
  const isTea  = cat === 'tea';
  const unit   = isTea ? 'cups' : 'pcs';

  let totalQty = 0, totalRev = 0;
  tbody.innerHTML = '';

  items.forEach(p => {
    const sub    = Number(p.quantity) * Number(p.price);
    totalQty    += Number(p.quantity);
    totalRev    += sub;
    const tr     = document.createElement('tr');
    tr.className = 'border-b border-gray-100/60 last:border-0';
    tr.innerHTML = `
      <td class="py-1.5 px-4 text-gray-700 text-sm">${esc(p.name)}</td>
      <td class="py-1.5 px-2 text-right text-gray-500 text-sm">₹${parseFloat(p.price).toFixed(0)}</td>
      <td class="py-1.5 px-2 text-right font-semibold text-gray-800 text-sm">${p.quantity}</td>
      <td class="py-1.5 px-4 text-right text-gray-800 text-sm">₹${sub.toFixed(0)}</td>`;
    tbody.appendChild(tr);
  });

  tfoot.innerHTML = `
    <tr>
      <td class="py-2 px-4" colspan="2">Total</td>
      <td class="py-2 px-2 text-right">${totalQty}</td>
      <td class="py-2 px-4 text-right">₹${totalRev.toFixed(0)}</td>
    </tr>`;

  document.getElementById(`${cat}-badge`).textContent = `${totalQty} ${unit}`;
  const revEl = document.getElementById(`${cat}-section-rev`);
  revEl.textContent = totalRev > 0 ? `₹${totalRev.toFixed(0)}` : '';
}

// ── UPDATE SUMMARY BAR ────────────────────────────────────────────
function updateSummary() {
  const tea = products.filter(p => p.category === 'tea');
  const cig = products.filter(p => p.category === 'cigarette');

  const teaQty = tea.reduce((a, p) => a + Number(p.quantity), 0);
  const cigQty = cig.reduce((a, p) => a + Number(p.quantity), 0);
  const teaRev = tea.reduce((a, p) => a + Number(p.quantity) * Number(p.price), 0);
  const cigRev = cig.reduce((a, p) => a + Number(p.quantity) * Number(p.price), 0);

  document.getElementById('sum-tea').textContent   = teaQty;
  document.getElementById('sum-cig').textContent   = cigQty;
  document.getElementById('sum-total').textContent = `₹${(teaRev + cigRev).toFixed(0)}`;
}

// ── TOGGLE SECTION ────────────────────────────────────────────────
function toggleSection(cat) {
  sectionOpen[cat] = !sectionOpen[cat];
  const bd  = document.getElementById(`${cat}-breakdown`);
  const chv = document.getElementById(`${cat}-chevron`);
  bd.classList.toggle('open', sectionOpen[cat]);
  chv.classList.toggle('open', sectionOpen[cat]);
}

// ── COUNT BUTTONS (pointer events — no double-fire) ───────────────
const recentFires = new Set();

function handleCount(e) {
  e.preventDefault();
  const btn = e.currentTarget;
  const key = `${btn.dataset.id}-${btn.dataset.delta}`;
  if (recentFires.has(key)) return;
  recentFires.add(key);
  setTimeout(() => recentFires.delete(key), 320);

  updateQty(parseInt(btn.dataset.id), parseInt(btn.dataset.delta));
}

const pendingSync = {};

function updateQty(id, delta) {
  const p = products.find(x => x.id == id);
  if (!p) return;

  // Optimistic update
  p.quantity = Math.max(0, Number(p.quantity) + Number(delta));

  const el = document.getElementById(`qty-${id}`);
  el.textContent = p.quantity;
  el.classList.remove('qty-pop');
  void el.offsetWidth; // reflow
  el.classList.add('qty-pop');

  renderBreakdown(p.category);
  updateSummary();

  // Debounced server sync
  clearTimeout(pendingSync[id]);
  pendingSync[id] = setTimeout(async () => {
    try {
      const res  = await fetch('api.php?action=update_qty', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: id, delta })
      });
      const data = await res.json();
      const serverQty = Number(data.quantity);
      if (Number.isFinite(serverQty)) {
        // Reconcile with server truth
        if (serverQty !== Number(p.quantity)) {
          p.quantity = serverQty;
          document.getElementById(`qty-${id}`).textContent = p.quantity;
          renderBreakdown(p.category);
          updateSummary();
        }
      }
    } catch (_) { /* silent — optimistic value stays */ }
  }, 150);
}

// ── RESET DAY ─────────────────────────────────────────────────────
async function resetDay() {
  if (!confirm('Reset all counts for today to zero?')) return;
  try {
    await fetch('api.php?action=reset_day', { method: 'POST' });
    products.forEach(p => p.quantity = 0);
    renderAll();
    showToast('Day reset ✓');
  } catch (_) {
    showToast('⚠️ Reset failed');
  }
}

// ── CIGARETTE MODAL ───────────────────────────────────────────────
function openCigModal() {
  const rows = document.getElementById('cigModalRows');
  rows.innerHTML = '';
  products.filter(p => p.category === 'cigarette')
          .forEach(p => addCigRow(p.id, p.name, p.price));
  document.getElementById('cigModal').classList.remove('hidden');
  document.body.style.overflow = 'hidden';
}

function closeCigModal() {
  document.getElementById('cigModal').classList.add('hidden');
  document.body.style.overflow = '';
}

function handleModalBackdrop(e) {
  if (e.target === e.currentTarget) closeCigModal();
}

function addCigRow(id = '', name = '', price = '') {
  const rows = document.getElementById('cigModalRows');
  const div  = document.createElement('div');
  div.className    = 'flex items-center gap-2 drag-row';
  div.dataset.rowId = id;
  div.setAttribute('draggable', 'true');
  div.innerHTML = `
    <button type="button" title="Drag to reorder"
      class="w-10 h-10 min-w-[40px] flex items-center justify-center rounded-full
             bg-amber-50 text-amber-700 text-lg font-bold cursor-grab active:cursor-grabbing">≡</button>
    <input type="text" placeholder="Brand name" value="${esc(name)}"
      autocomplete="off" autocorrect="off" spellcheck="false"
      class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm
             focus:outline-none focus:ring-2 focus:ring-amber-400 bg-gray-50">
    <div class="relative w-24">
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none">₹</span>
      <input type="number" inputmode="decimal" placeholder="0" value="${price > 0 ? price : ''}"
        class="w-full border border-gray-200 rounded-xl pl-7 pr-3 py-2.5 text-sm text-right
               focus:outline-none focus:ring-2 focus:ring-amber-400 bg-gray-50">
    </div>
    <button onclick="this.closest('[data-row-id]').remove()"
      class="w-10 h-10 min-w-[40px] flex items-center justify-center rounded-full
             bg-red-50 text-red-500 font-bold text-xl active:bg-red-100">×</button>`;
  attachCigRowDragEvents(div);
  rows.appendChild(div);
}

function attachCigRowDragEvents(row) {
  // Mouse/desktop drag-drop
  row.addEventListener('dragstart', () => {
    draggedCigRow = row;
    row.classList.add('dragging');
  });

  row.addEventListener('dragover', (e) => {
    e.preventDefault();
    row.classList.add('over');
  });

  row.addEventListener('dragleave', () => {
    row.classList.remove('over');
  });

  row.addEventListener('drop', (e) => {
    e.preventDefault();
    row.classList.remove('over');
    if (!draggedCigRow || draggedCigRow === row) return;
    reorderCigRows(draggedCigRow, row, e.clientY);
  });

  row.addEventListener('dragend', () => {
    row.classList.remove('dragging');
    clearCigDragStyles();
    draggedCigRow = null;
  });

  // Touch drag-drop (mobile)
  row.addEventListener('touchstart', () => {
    draggedCigRow = row;
    row.classList.add('dragging');
  }, { passive: true });

  row.addEventListener('touchmove', (e) => {
    if (!draggedCigRow) return;
    const t = e.touches[0];
    const target = document.elementFromPoint(t.clientX, t.clientY)?.closest('.drag-row');
    if (!target || target === draggedCigRow) return;
    e.preventDefault();
    const rect = target.getBoundingClientRect();
    const insertAfter = t.clientY > rect.top + rect.height / 2;
    const parent = target.parentNode;
    if (insertAfter) {
      parent.insertBefore(draggedCigRow, target.nextSibling);
    } else {
      parent.insertBefore(draggedCigRow, target);
    }
  }, { passive: false });

  row.addEventListener('touchend', () => {
    if (draggedCigRow) draggedCigRow.classList.remove('dragging');
    clearCigDragStyles();
    draggedCigRow = null;
  });
}

function reorderCigRows(source, target, clientY) {
  const parent = target.parentNode;
  const rect = target.getBoundingClientRect();
  const insertAfter = clientY > rect.top + rect.height / 2;
  if (insertAfter) {
    parent.insertBefore(source, target.nextSibling);
  } else {
    parent.insertBefore(source, target);
  }
}

function clearCigDragStyles() {
  document.querySelectorAll('#cigModalRows .drag-row').forEach((el) => {
    el.classList.remove('dragging', 'over');
  });
}

async function saveCigarettes() {
  const rows = document.querySelectorAll('#cigModalRows > [data-row-id]');
  const items = [];
  rows.forEach((row, idx) => {
    const inputs = row.querySelectorAll('input');
    const name   = inputs[0].value.trim();
    const price  = parseFloat(inputs[1].value);
    const rawId  = row.dataset.rowId;
    const id     = rawId ? parseInt(rawId) : null;
    if (name && price > 0) items.push({ id, name, price, sort_order: idx + 1 });
  });

  try {
    const res  = await fetch('api.php?action=save_cigarettes', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(items)
    });
    const data = await res.json();
    if (data.ok) {
      closeCigModal();
      await loadSales();
      showToast('Cigarettes saved ✓');
    } else {
      showToast('⚠️ ' + (data.error || 'Save failed'));
    }
  } catch (_) {
    showToast('⚠️ Network error');
  }
}

// ── TOAST ─────────────────────────────────────────────────────────
let toastTimer;
function showToast(msg) {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.style.opacity = '1';
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.style.opacity = '0', 2200);
}

// ── HTML ESCAPE ───────────────────────────────────────────────────
function esc(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;').replace(/</g, '&lt;')
    .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function normalizeProduct(p) {
  return {
    ...p,
    id: Number(p.id),
    price: Number(p.price),
    quantity: Number(p.quantity) || 0,
    sort_order: Number(p.sort_order) || 0
  };
}

// ── WELCOME SPLASH ────────────────────────────────────────────────
(function () {
  const splash = document.getElementById('welcomeSplash');
  if (!splash) return;

  let dismissed = false;
  window.dismissSplash = function () {
    if (dismissed) return;
    dismissed = true;
    clearTimeout(autoTimer);
    splash.classList.add('hide');
    setTimeout(() => {
      splash.style.display = 'none';
    }, 650);
  };

  // Auto-dismiss after bar animation finishes
  var autoTimer = setTimeout(window.dismissSplash, 3000);
})();

// ── INIT ──────────────────────────────────────────────────────────
loadSales();
</script>
</body>
</html>
