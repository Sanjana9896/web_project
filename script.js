const pages = [
  ['dashboard', '▦', 'Dashboard',           'Overview' ],
  ['inventory', '◉', 'Medicine inventory',  'Workspace'],
  ['pending',   '☷', 'Paid pending orders', 'Workspace'],
  ['process',   '☑', 'Process order',       'Workspace'],
  ['delivery',  '♧', 'Delivery handoff',    'Workspace']
];

let current     = 'dashboard';
let activeOrder = '1042';
let category    = 'All categories';

const orders = [
  { id: '1042', customer: 'Fahim Ferdous',     items: 3, total: 640,  status: 'Pending',    address: 'House 12, Road 4, Banani, Dhaka' },
  { id: '1037', customer: 'Tonmoy Paul',       items: 4, total: 860,  status: 'Pending',    address: 'House 8, Road 2, Dhanmondi, Dhaka' },
  { id: '1040', customer: 'Shariqah Ruhee',    items: 5, total: 1120, status: 'Pending',    address: 'House 12, Road 4, Banani, Dhaka' },
  { id: '1038', customer: 'Maria Binte Haque', items: 2, total: 420,  status: 'Processing', address: 'Road 7, Uttara, Dhaka' },
  { id: '1031', customer: 'Puja Saha',         items: 3, total: 480,  status: 'Ready',      address: 'House 9, Road 2, Uttara' },
  { id: '1029', customer: 'Toufik Rahman',     items: 2, total: 265,  status: 'Ready',      address: 'Shop 4, Mirpur 10' },
  { id: '1026', customer: 'Sohan Ahmed',       items: 2, total: 305,  status: 'Ready',      address: 'House 21, Road 7, Dhanmondi' }
];

const medicines = [
  ['Napa Extra 500mg',      'Pain relief',   18,  'pcs',   '৳ 1.50'  ],
  ['Seclo 20mg',            'Gastro',        26,  'pcs',   '৳ 6.00'  ],
  ['Fexo 120mg',            'Allergy',       210, 'pcs',   '৳ 8.00'  ],
  ['Amoxicillin 500mg',     'Antibiotic',    145, 'pcs',   '৳ 7.50'  ],
  ['Insulin Mixtard 30/70', 'Diabetes care', 4,   'vials', '৳ 420.00'],
  ['Antacid Plus Syrup',    'Gastro',        88,  'btl',   '৳ 95.00' ],
  ['Losectil 20mg',         'Gastro',        132, 'pcs',   '৳ 9.00'  ]
];

const itemsByOrder = {
  '1042': [
    ['Napa Extra 500mg',   'Strip of 10 tablets', 2, true ],
    ['Antacid Plus Syrup', '200ml bottle',        1, true ],
    ['Fexo 120mg',         'Strip of 10 tablets', 1, false]
  ],
  '1040': [
    ['Seclo 20mg', 'Strip of 10 tablets', 1, true],
    ['Fexo 120mg', 'Strip of 10 tablets', 1, true]
  ],
  '1037': [
    ['Napa Extra 500mg', 'Strip of 10 tablets', 2, true ],
    ['Losectil 20mg',    'Strip of 10 tablets', 2, false]
  ],
  '1038': [
    ['Amoxicillin 500mg', 'Strip of 10 capsules', 2, true]
  ],
  '1031': [
    ['Seclo 20mg', 'Strip of 10 tablets', 1, true],
    ['Fexo 120mg', 'Strip of 10 tablets', 1, true]
  ]
};

function esc(s) {
  return String(s).replace(/[&<>"']/g, function(c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
  });
}

function money(n) {
  return '৳ ' + Number(n).toLocaleString('en-BD');
}

function deliveryCount() {
  return orders.filter(function(o) { return o.status === 'Ready'; }).length;
}

function matches(s) {
  var el = document.getElementById('search');
  var q = el ? el.value.trim().toLowerCase() : '';
  return !q || s.toLowerCase().indexOf(q) !== -1;
}

function title(text, subtitle) {
  return '<div class="title"><h1>' + text + '</h1><p>' + subtitle + '</p></div>';
}

function card(content, cls) {
  if (!cls) cls = '';
  return '<div class="card ' + cls + '">' + content + '</div>';
}

function navRender() {
  var overviewLink   = pages.slice(0, 1).map(navLink).join('');
  var workspaceLinks = pages.slice(1).map(navLink).join('');
  document.getElementById('nav').innerHTML =
    '<div class="nav-label">OVERVIEW</div>' +
    overviewLink +
    '<div class="nav-label" style="margin-top:8px">WORKSPACE</div>' +
    workspaceLinks;
}

function navLink(p) {
  var key = p[0], icon = p[1], label = p[2];
  var activeClass = current === key ? 'active' : '';
  var badge = '';
  if (key === 'pending') {
    badge = '<span class="badge">7</span>';
  } else if (key === 'delivery') {
    badge = '<span class="badge">' + deliveryCount() + '</span>';
  }
  return '<a href="#' + key + '" class="' + activeClass + '" onclick="go(\'' + key + '\');return false"><span class="icon">' + icon + '</span>' + label + badge + '</a>';
}

function go(page, id) {
  current = page;
  if (id) activeOrder = id;
  render();
}

function render() {
  navRender();

  var pg = pages.find(function(x) { return x[0] === current; });
  document.getElementById('crumbLabel').textContent = pg[3];
  document.getElementById('crumbTitle').textContent = pg[2];

  var root = document.getElementById('content');
  if (current === 'dashboard') root.innerHTML = dashboard();
  else if (current === 'inventory') root.innerHTML = inventory();
  else if (current === 'pending') root.innerHTML = pending();
  else if (current === 'process') root.innerHTML = processPage();
  else root.innerHTML = delivery();
}

function dashboard() {
  return title('Good morning, Mohammad Aqil 👋', "Here's what needs your attention at the counter today.") +
    renderStats() +
    '<div class="cards columns">' + renderActionPanel() + renderStockPanel() + '</div>';
}

function renderStats() {
  var data = [
    ['☷', '7',              'Paid pending orders'],
    ['◷', '4',              'In processing'      ],
    ['♧', deliveryCount(),  'Ready for delivery' ],
    ['△', '6',              'Low-stock medicines']
  ];
  return '<div class="cards stats">' + data.map(renderStatCard).join('') + '</div>';
}

function renderStatCard(a) {
  return card('<div class="stat-icon">' + a[0] + '</div><b>' + a[1] + '</b><span>' + a[2] + '</span>', 'stat');
}

function renderActionPanel() {
  var rows = orders
    .filter(function(o) { return o.status !== 'Pending' || ['1042', '1038', '1031'].indexOf(o.id) !== -1; })
    .slice(0, 3)
    .map(renderActionRow)
    .join('');
  return card('<h2>Orders needing action</h2><div class="list">' + rows + '</div>', 'panel');
}

function renderActionRow(o) {
  var targetPage = o.status === 'Pending' ? 'pending' : (o.status === 'Ready' ? 'delivery' : 'process');
  var detail = o.status === 'Pending' ? 'Paid · ' + o.items + ' items · waiting to be packed' : (o.status === 'Ready' ? 'Packed · ready to notify delivery' : 'Packing in progress');
  var pillClass = o.status === 'Pending' ? 'pending' : (o.status === 'Ready' ? 'ready' : 'processing');

  return '<div class="actionrow" onclick="go(\'' + targetPage + '\',\'' + o.id + '\')"><div class="roundicon">⬡</div><div class="rowtext"><strong class="mono">#MD-' + o.id + ' · ' + o.customer + '</strong><small>' + detail + '</small></div><span class="pill ' + pillClass + '">' + o.status + '</span></div>';
}

function renderStockPanel() {
  var rows = [
    ['Napa Extra 500mg', 14],
    ['Seclo 20mg',       22],
    ['Fexo 120mg',       78]
  ];
  return card('<h2>Stock watch</h2>' + rows.map(renderStockRow).join(''), 'panel');
}

function renderStockRow(x) {
  var isLow = x[1] < 25;
  return '<div class="stockline"><strong>' + x[0] + '</strong><div class="bar"><i class="' + (isLow ? 'lowbar' : '') + '" style="width:' + x[1] + '%"></i></div><small>' + x[1] + '% left</small><span class="pill ' + (isLow ? 'low' : 'ok') + '">' + (isLow ? 'Low' : 'OK') + '</span></div>';
}

function inventory() {
  var cats = ['All categories', 'Pain relief', 'Gastro', 'Antibiotic', 'Diabetes care', 'Allergy'];

  var filterButtons = cats.map(function(c) {
    return '<button class="filter ' + (category === c ? 'active' : '') + '" onclick="category=\'' + c + '\';render()">' + c + '</button>';
  }).join('');

  var filtered = medicines.filter(function(m) {
    return (category === 'All categories' || m[1] === category) && matches(m.join(' '));
  });

  var tableRows = filtered.map(renderMedicineRow).join('');
  var tableHtml = '<div class="tablewrap"><table class="table"><thead><tr><th>Medicine</th><th>Category</th><th>Stock</th><th>Unit price</th><th>Status</th></tr></thead><tbody>' + tableRows + '</tbody></table></div>';

  var emptyHtml = filtered.length === 0 ? '<div class="empty">No medicines match your search.</div>' : '';

  return title('Medicine inventory', 'Search stock and prices while you help a customer.') +
    '<div class="categories">' + filterButtons + '</div>' +
    card(tableHtml) +
    emptyHtml;
}

function renderMedicineRow(m) {
  var name = m[0], cat = m[1], stock = m[2], unit = m[3], price = m[4];
  var isLow = stock < 30;
  return '<tr><td><b>' + name + '</b></td><td>' + cat + '</td><td><div style="display:flex;align-items:center;gap:10px"><div class="bar"><i class="' + (isLow ? 'lowbar' : '') + '" style="width:' + Math.min(100, stock / 2) + '%"></i></div>' + stock + ' ' + unit + '</div></td><td><b>' + price + '</b></td><td><span class="pill ' + (isLow ? 'low' : 'ok') + '">' + (isLow ? 'Low stock' : 'In stock') + '</span></td></tr>';
}

function pending() {
  var rows = orders.filter(function(o) { return o.status === 'Pending' && matches(o.id + ' ' + o.customer); });

  var tableRows = rows.map(renderPendingRow).join('');
  var tableHtml = '<div class="tablewrap"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead><tbody>' + tableRows + '</tbody></table></div>';

  var emptyHtml = rows.length ? '' : '<div class="empty">No pending orders match your search.</div>';

  return title('Paid pending orders', 'Paid online orders waiting for packaging to start.') +
    '<div class="notice"><span class="bubble">7</span>orders paid and waiting — pick one to start packaging</div>' +
    card(tableHtml + emptyHtml);
}

function renderPendingRow(o) {
  return '<tr><td class="mono">#MD-' + o.id + '</td><td>' + o.customer + '</td><td>' + o.items + ' items</td><td><b>' + money(o.total) + '</b></td><td><span class="pill paid">Paid</span></td><td><span class="pill pending">Pending</span></td><td><button class="btn dark small" onclick="startOrder(\'' + o.id + '\')">Start packaging</button></td></tr>';
}

function processPage() {
  var o = orders.find(function(x) { return x.id === activeOrder; }) ||
          orders.find(function(x) { return x.status === 'Processing'; }) ||
          orders.find(function(x) { return x.status === 'Pending'; }) ||
          orders[0];
  activeOrder = o.id;

  var its = itemsByOrder[o.id] || itemsByOrder['1042'];

  return title('Process order', 'Pack the items, then move the order to processing.') +
    renderOrderInfo(o) +
    renderSteps() +
    '<div class="cards processgrid">' + renderItemsPanel(o, its) + renderSummaryPanel(o) + '</div>';
}

function renderOrderInfo(o) {
  return card(
    '<div><small>ORDER #MD-' + o.id + '</small><strong>' + o.customer + '</strong><p>01711-223344 · ' + o.address + '</p></div><span class="pill paid">Payment received</span>',
    'orderinfo'
  );
}

function renderSteps() {
  return card(
    '<div class="step done"><span class="circle">✓</span>Paid<div class="connector"></div></div><div class="step active"><span class="circle">2</span>Packaging<div class="connector"></div></div><div class="step"><span class="circle">3</span>Processing<div class="connector"></div></div><div class="step"><span class="circle">4</span>Shipped</div>',
    'steps'
  );
}

function renderItemsPanel(o, its) {
  var rows = its.map(function(item, i) { return renderItemRow(o.id, item, i); }).join('');
  return card('<h2>Items to pack</h2><div class="items">' + rows + '</div>', 'panel');
}

function renderItemRow(orderId, item, i) {
  var name = item[0], desc = item[1], qty = item[2], checked = item[3];
  return '<label class="item ' + (checked ? 'checked' : '') + '">' +
    '<input type="checkbox" ' + (checked ? 'checked' : '') + ' onchange="toggleItem(\'' + orderId + '\',' + i + ',this.checked)">' +
    '<span class="itemname"><strong>' + name + '</strong><small>' + desc + '</small></span>' +
    '<span class="qty">× ' + qty + '</span>' +
    '</label>';
}

function renderSummaryPanel(o) {
  var subtotal = money(o.total - 60);
  var fee      = money(60);
  var total    = money(o.total);

  return card(
    '<h2>Order summary</h2>' +
    '<div class="summaryline"><span>Subtotal</span><b>' + subtotal + '</b></div>' +
    '<div class="summaryline"><span>Delivery fee</span><b>' + fee + '</b></div>' +
    '<div class="summaryline total"><span>Total paid</span><b>' + total + '</b></div>' +
    '<button class="btn summarybtn" onclick="markProcessing(\'' + o.id + '\')">Mark as processing</button>' +
    '<button type="button" class="btn outline summarybtn" onclick="toast(\'Progress saved for order #MD-' + o.id + '\')">Save progress</button>',
    'panel'
  );
}

function delivery() {
  var ready = orders.filter(function(o) {
    return o.status === 'Ready' && matches(o.id + ' ' + o.customer + ' ' + o.address);
  });

  var packedAges = { '1031': '12 min', '1029': '40 min', '1026': '1 hr' };

  var cardRows  = ready.map(function(o) { return renderHandoffCard(o, packedAges); }).join('');
  var emptyHtml = ready.length ? '' : '<div class="empty">No packed orders match your search.</div>';

  return title('Delivery handoff', 'Packed orders ready to notify the delivery person.') +
    '<div class="notice"><span class="bubble">' + deliveryCount() + '</span>orders packed and waiting for delivery pickup</div>' +
    cardRows +
    emptyHtml;
}

function renderHandoffCard(o, packedAges) {
  var age      = packedAges[o.id] || '12 min';
  var btnClass = o.notified ? 'done' : '';
  var btnLabel = o.notified ? 'Notified ✓' : 'Notify delivery';

  return card(
    '<div class="truck">♧</div>' +
    '<div class="handoff-main">' +
      '<strong>#MD-' + o.id + ' · ' + o.customer + '</strong>' +
      '<small>Packed ' + age + ' ago · ' + o.address.split(',')[0] + ' · ' + money(o.total) + '</small>' +
    '</div>' +
    '<span class="pill ready">Packed</span>' +
    '<button class="btn small ' + btnClass + '" onclick="notifyDelivery(\'' + o.id + '\')">' + btnLabel + '</button>',
    'handoff'
  );
}

function startOrder(id) {
  var o = orders.find(function(x) { return x.id === id; });
  if (o) o.status = 'Processing';
  activeOrder = id;
  toast('Packaging started for order #MD-' + id);
  go('process', id);
}

function toggleItem(id, n, checked) {
  itemsByOrder[id][n][3] = checked;
  render();
}

function markProcessing(id) {
  var o = orders.find(function(x) { return x.id === id; });
  if (itemsByOrder[id].some(function(i) { return !i[3]; })) {
    toast('Check every item before continuing');
    return;
  }
  o.status = 'Ready';
  toast('Order #MD-' + id + ' is ready for delivery');
  go('delivery', id);
}

function notifyDelivery(id) {
  var o = orders.find(function(x) { return x.id === id; });
  o.notified = true;
  toast('Delivery person notified for #MD-' + id);
  render();
}

let timer;

function toast(message) {
  var host = document.getElementById('toastHost');
  host.innerHTML = '<div class="toast">' + esc(message) + '</div>';
  clearTimeout(timer);
  timer = setTimeout(function() { host.innerHTML = ''; }, 2600);
}

document.getElementById('search').addEventListener('input', function() {
  var el  = document.getElementById('search');
  var val = el.value;
  var pos = el.selectionStart;

  render();
  el = document.getElementById('search');

  el.value = val;
  el.focus();
  el.setSelectionRange(pos, pos);
});

render();