// Dashboard Module

async function loadDashboard() {
  const stats = await DB.getDashboardStats();
  if (!stats) return;

  document.getElementById('statOrders').textContent = stats.ordersToday;
  const ordDiff = stats.ordersToday - stats.ordersYesterday;
  document.getElementById('statOrdersSub').textContent =
    ordDiff >= 0 ? `↑ ${ordDiff} vs yesterday` : `↓ ${Math.abs(ordDiff)} vs yesterday`;

  document.getElementById('statRevenue').textContent = formatCurrency(stats.revenueToday);
  const revDiff = stats.revenueToday - stats.revenueYesterday;
  document.getElementById('statRevenueSub').textContent =
    revDiff >= 0 ? `↑ ${formatCurrency(revDiff)} vs yesterday` : `↓ ${formatCurrency(Math.abs(revDiff))} vs yesterday`;

  document.getElementById('statPending').textContent = stats.pendingOrders;
  document.getElementById('statCustomers').textContent = stats.totalCustomers;
  document.getElementById('statCustomersSub').textContent = 'Total registered';

  const badge = document.getElementById('pendingBadge');
  if (stats.pendingOrders > 0) {
    badge.textContent = stats.pendingOrders;
    badge.style.display = 'inline-block';
  } else {
    badge.style.display = 'none';
  }

  await renderRecentOrders();

  await renderTopItems();
}

async function renderRecentOrders() {
  const allOrders = await DB.getOrders();
  const orders = allOrders
    .sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt))
    .slice(0, 6);

  const container = document.getElementById('recentOrdersList');
  if (!orders.length) {
    container.innerHTML = '<div class="empty-state"><i class="bi bi-receipt"></i><p>No orders yet</p></div>';
    return;
  }

  container.innerHTML = orders.map(o => `
    <div class="recent-order-item" onclick="viewOrderDetail(${o.id})">
      <div class="order-num">${o.orderNumber}</div>
      <div class="order-info">
        <div class="order-customer">${o.customerName}</div>
        <div class="order-items-preview">${o.items.map(i => i.name).join(', ')}</div>
      </div>
      <div class="status-badge status-${o.status}">${o.status}</div>
      <div class="order-amount">${formatCurrency(o.total)}</div>
    </div>
  `).join('');
}

async function renderTopItems() {
  const items = await DB.getTopItems(5);
  const container = document.getElementById('topItemsList');

  if (!items.length) {
    container.innerHTML = '<div class="empty-state" style="padding:20px"><p>No sales today yet</p></div>';
    return;
  }

  container.innerHTML = items.map((item, i) => `
    <div class="top-item">
      <div class="top-item-rank">${i + 1}</div>
      <div class="top-item-name">${item.name}</div>
      <div class="top-item-count">${item.count} sold</div>
    </div>
  `).join('');
}
