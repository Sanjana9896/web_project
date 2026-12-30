const pages = [
  ['dashboard', '▦', 'Dashboard',           'Overview' ],
  ['inventory', '◉', 'Medicine inventory',  'Workspace'],
  ['pending',   '☷', 'Paid pending orders', 'Workspace'],
  ['process',   '☑', 'Process order',       'Workspace'],
  ['delivery',  '♧', 'Delivery handoff',    'Workspace'],
  ['history',   '◷', 'Order history',       'Workspace']
];

let current     = 'dashboard';
let activeOrder = '';
let category    = 'All categories';

 
const data = JSON.parse(document.getElementById('salesData').textContent);
const orders = data.orders;
const medicines = data.medicines;
const itemsByOrder = data.items;
const userName = data.name;
const token = data.token;

function esc(s) {
  return String(s).replace(/[&<>"']/g, function(c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
  });
}

function money(n) {
  return 'BDT ' + Number(n).toLocaleString('en-BD');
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
    badge = '<span class="badge">' + orders.filter(o => o.status === 'Pending').length + '</span>';
  } else if (key === 'delivery') {
    badge = '<span class="badge">' + deliveryCount() + '</span>';
  }
  return '<a href="#' + key + '" class="' + activeClass + '" onclick="go(\'' + key + '\');return false"><span class="icon">' + icon + '</span>' + label + badge + '</a>';
}

 
function go(page, id) {
  const hash = '#' + page + (id ? '-' + id : '');
  if (location.hash !== hash) history.pushState({salesPage: true}, '', hash);
  current = page;
  activeOrder = id || '';
  render();
}

function goBack() {
  if (history.state && history.state.salesPage) {
    history.back();
    return;
  }
  history.replaceState({salesRoot: true}, '', '#dashboard');
  syncPage();
}

 
function render() {
  navRender();
  document.getElementById('salesBack').hidden = current === 'dashboard';
  document.getElementById('salesLogout').hidden = current !== 'dashboard';

  var pg = pages.find(function(x) { return x[0] === current; });
  document.getElementById('crumbLabel').textContent = pg[3];
  document.getElementById('crumbTitle').textContent = pg[2];

  var root = document.getElementById('content');
  if (current === 'dashboard') root.innerHTML = dashboard();
  else if (current === 'inventory') root.innerHTML = inventory();
  else if (current === 'pending') root.innerHTML = pending();
  else if (current === 'process') root.innerHTML = processPage();
  else if (current === 'history') root.innerHTML = historyPage();
  else root.innerHTML = delivery();
}

function historyPage() {
  const rows = data.events.filter(e => matches(e.order_code + ' ' + e.status)).map(e =>
    '<tr><td>MD-' + esc(e.order_code) + '</td><td>' + esc(e.action_type) + '</td><td>' + esc(e.status) +
    '</td><td><button class="btn small" onclick="editEvent(' + Number(e.id) + ')">Edit</button> ' +
    '<button class="btn outline small" onclick="deleteEvent(' + Number(e.id) + ')">Delete</button></td></tr>').join('');
  return title('Order history', 'View the packing and handoff records.') + card(
    '<div class="tablewrap"><table class="table"><thead><tr><th>Order</th><th>Action</th><th>Status</th><th>Actions</th></tr></thead><tbody>' +
    rows + '</tbody></table></div>');
}
function editEvent(id) {
  const status = prompt('Enter Processing, Ready or Notified');
  if (status) change('update_event', {id: id, status: status}, 'history');
}
function deleteEvent(id) {
  if (confirm('Delete this history record?')) change('delete_event', {id: id}, 'history');
}

function dashboard() {
  return title('Welcome, ' + userName, "Here's what needs your attention at the counter today.") +
    renderStats() +
    '<div class="cards columns">' + renderActionPanel() + renderStockPanel() + '</div>';
}

function renderStats() {
  var data = [
    ['☷', orders.filter(o => o.status === 'Pending').length,              'Paid pending orders'],
    ['◷', orders.filter(o => o.status === 'Processing').length,              'In processing'      ],
    ['♧', deliveryCount(),  'Ready for delivery' ],
    ['△', medicines.filter(m => m[2] < 30).length,              'Low-stock medicines']
  ];
  return '<div class="cards stats">' + data.map(renderStatCard).join('') + '</div>';
}

function renderStatCard(a) {
  return card('<div class="stat-icon">' + a[0] + '</div><b>' + a[1] + '</b><span>' + a[2] + '</span>', 'stat');
}

function renderActionPanel() {
  var rows = orders.filter(function(o) { return o.status !== 'Notified'; })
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
  var rows = medicines.slice(0, 3).map(function(m) { return [m[0], Math.min(100, m[2])]; });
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
    '<div class="notice"><span class="bubble">' + rows.length + '</span>orders paid and waiting — pick one to start packaging</div>' +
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
  if (!o) return title('Process order', 'No orders available.');
  activeOrder = o.id;
  if (o.status === 'Pending') {
    return title('Process order', 'Start packaging this paid order.') + renderOrderInfo(o) +
      card('<button class="btn" onclick="startOrder(\'' + o.id + '\')">Start packaging</button>', 'panel');
  }
  if (o.status !== 'Processing') {
    return title('Process order', 'This order has moved to delivery handoff.') +
      card('<button class="btn" onclick="go(\'delivery\')">Delivery handoff</button>', 'panel');
  }

  var its = itemsByOrder[o.id] || [];

  return title('Process order', 'Pack the items, then move the order to processing.') +
    renderOrderInfo(o) +
    renderSteps() +
    '<div class="cards processgrid">' + renderItemsPanel(o, its) + renderSummaryPanel(o) + '</div>';
}

function renderOrderInfo(o) {
  return card(
    '<div><small>ORDER #MD-' + o.id + '</small><strong>' + o.customer + '</strong><p>' + o.phone + ' · ' + o.address + '</p></div><span class="pill paid">Payment received</span>',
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
  var subtotal = money(o.total - o.fee);
  var fee      = money(o.fee);
  var total    = money(o.total);

  return card(
    '<h2>Order summary</h2>' +
    '<div class="summaryline"><span>Subtotal</span><b>' + subtotal + '</b></div>' +
    '<div class="summaryline"><span>Delivery fee</span><b>' + fee + '</b></div>' +
    '<div class="summaryline total"><span>Total paid</span><b>' + total + '</b></div>' +
    '<button class="btn summarybtn" onclick="markProcessing(\'' + o.id + '\')">Mark as processing</button>' +
    '<button type="button" class="btn outline summarybtn" onclick="toast(\'Progress saves when you check each item.\')">Save progress</button>',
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
  var age = 'recently';
  var btnClass = o.notified ? 'done' : '';
  var btnLabel = o.notified ? 'Notified ✓' : 'Notify delivery';

  return card(
    '<div class="truck">♧</div>' +
    '<div class="handoff-main">' +
      '<strong>#MD-' + o.id + ' · ' + o.customer + '</strong>' +
      '<small>Packed ' + age + ' · ' + o.address.split(',')[0] + ' · ' + money(o.total) + '</small>' +
    '</div>' +
    '<span class="pill ready">Packed</span>' +
    '<button class="btn small ' + btnClass + '" onclick="notifyDelivery(\'' + o.id + '\')">' + btnLabel + '</button>',
    'handoff'
  );
}

 
async function send(action, fields) {
  const form = new URLSearchParams(Object.assign({action: action, token: token}, fields));
  const response = await fetch('s_process.php', {method: 'POST', body: form});
  const result = await response.json();
  if (!response.ok) throw new Error(result.message || 'Please try again.');
  return result;
}
 
async function change(action, fields, page, id) {
  try {
    const result = await send(action, fields);
    if (action === 'notify_delivery') alert(result.message + ' — share this demo OTP with the customer.');
    sessionStorage.setItem('salesMessage', result.message);
    const hash = '#' + page + (id ? '-' + id : '');
    if (location.hash !== hash) history.pushState({salesPage: true}, '', hash);
    location.reload();
  } catch (error) { toast(error.message); }
}
function startOrder(id) {
  change('start_packaging', {id: id}, 'process', id);
}
function toggleItem(id, n, checked) {
  change('check_item', {id: id, item: n, checked: checked ? 1 : 0}, 'process', id);
}
function markProcessing(id) {
  if ((itemsByOrder[id] || []).some(i => !i[3])) { toast('Check every item before continuing'); return; }
  change('process_order', {id: id}, 'delivery');
}
function notifyDelivery(id) {
  change('notify_delivery', {id: id}, 'delivery');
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

function syncPage() {
  const route = location.hash.slice(1).split('-');
  current = pages.some(p => p[0] === route[0]) ? route[0] : 'dashboard';
  activeOrder = route[1] || '';
  render();
}
if (!history.state) history.replaceState({salesRoot: true}, '', location.href);
window.addEventListener('popstate', syncPage);
window.addEventListener('hashchange', syncPage);
window.addEventListener('pageshow', event => {
  if (event.persisted) location.reload();
});
syncPage();
const message = sessionStorage.getItem('salesMessage');
if (message) { sessionStorage.removeItem('salesMessage'); toast(message); }
