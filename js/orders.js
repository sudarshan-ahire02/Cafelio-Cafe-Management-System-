// Orders Module

let currentOrderFilter = 'all';

async function loadOrders(filter) {
  currentOrderFilter = filter || currentOrderFilter;
  const orders = await DB.getOrdersByStatus(currentOrderFilter);
  orders.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
  renderOrdersTable(orders);
}

function filterOrders(status, btn) {
  currentOrderFilter = status;
  document.querySelectorAll('#orderFilterTabs .filter-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  loadOrders(status);
}

function renderOrdersTable(orders) {
  const wrap = document.getElementById('ordersTable');

  if (!orders.length) {
    wrap.innerHTML = `
      <div class="empty-state">
        <i class="bi bi-receipt"></i>
        <p>No ${currentOrderFilter === 'all' ? '' : currentOrderFilter} orders found</p>
      </div>`;
    return;
  }

  wrap.innerHTML = `
    <table class="orders-table">
      <thead>
        <tr>
          <th>Order #</th>
          <th>Customer</th>
          <th>Items</th>
          <th>Type</th>
          <th>Payment</th>
          <th>Total</th>
          <th>Status</th>
          <th>Time</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        ${orders.map(o => `
          <tr onclick="viewOrderDetail(${o.id})">
            <td class="order-id-cell">${o.orderNumber}</td>
            <td>${o.customerName}</td>
            <td style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
              ${o.items.map(i => `${i.name} ×${i.qty}`).join(', ')}
            </td>
            <td><span style="text-transform:capitalize">${o.type}</span></td>
            <td style="text-transform:capitalize">${o.payment}</td>
            <td><strong>${formatCurrency(o.total)}</strong></td>
            <td><span class="status-badge status-${o.status}">${o.status}</span></td>
            <td style="color:#aaa;font-size:12px">${formatDateShort(o.createdAt)}</td>
            <td onclick="event.stopPropagation()">
              ${currentUser.role !== 'customer' ? `<button class="btn-delete" onclick="deleteOrderConfirm(${o.id})" title="Delete"><i class="bi bi-trash"></i></button>` : ''}
            </td>
          </tr>
        `).join('')}
      </tbody>
    </table>`;
}

async function viewOrderDetail(id) {
  const order = await DB.getOrderById(id);
  if (!order) return;

  const body = document.getElementById('orderDetailBody');
  const footer = document.getElementById('orderDetailFooter');

  body.innerHTML = `
    <div class="order-detail-header">
      <div>
        <h4 style="font-family:var(--font-display);font-size:20px;color:var(--coffee)">${order.orderNumber}</h4>
        <p style="color:#aaa;font-size:13px;margin-top:4px">${formatDate(order.createdAt)}</p>
      </div>
      <span class="status-badge status-${order.status}">${order.status}</span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
      <div style="background:var(--cream);padding:12px;border-radius:10px">
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--caramel-dark);margin-bottom:4px">Customer</div>
        <div style="font-weight:500">${order.customerName}</div>
      </div>
      <div style="background:var(--cream);padding:12px;border-radius:10px">
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--caramel-dark);margin-bottom:4px">Order Type</div>
        <div style="font-weight:500;text-transform:capitalize">${order.type} · ${order.payment}</div>
      </div>
    </div>

    <div class="order-items-list">
      <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--caramel-dark);margin-bottom:8px">Items</div>
      ${order.items.map(item => `
        <div class="order-item-row">
          <span>${item.name} <span style="color:#aaa">×${item.qty}</span></span>
          <span style="font-family:var(--font-mono);font-weight:500">${formatCurrency(item.subtotal)}</span>
        </div>
      `).join('')}
    </div>

    <div class="order-total-section">
      <div class="total-row"><span>Subtotal</span><span>${formatCurrency(order.subtotal)}</span></div>
      <div class="total-row"><span>Tax (5%)</span><span>${formatCurrency(order.tax)}</span></div>
      <div class="total-row total-final"><span>Total</span><span>${formatCurrency(order.total)}</span></div>
    </div>

    ${order.notes ? `<div style="margin-top:12px;font-size:13px;color:#888">📝 ${order.notes}</div>` : ''}
  `;

  if (currentUser.role !== 'customer') {
    const statuses = ['pending','preparing','ready','completed','cancelled'];
    footer.innerHTML = `
      <div style="flex:1">
        <div style="font-size:12px;color:var(--caramel-dark);margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">Update Status</div>
        <div class="status-select-group">
          ${statuses.map(s => `
            <button class="status-btn ${s === order.status ? 'active' : ''}" onclick="updateOrderStatus(${id},'${s}',this)">
              ${s.charAt(0).toUpperCase() + s.slice(1)}
            </button>
          `).join('')}
        </div>
      </div>
    `;
  } else {
    footer.innerHTML = `<button class="btn-secondary-custom w-100" data-bs-dismiss="modal">Close</button>`;
  }

  new bootstrap.Modal(document.getElementById('orderDetailModal')).show();
}

async function updateOrderStatus(id, status, btn) {
  await DB.updateOrderStatus(id, status);
  document.querySelectorAll('#orderDetailFooter .status-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelector('#orderDetailModal .status-badge').className = `status-badge status-${status}`;
  document.querySelector('#orderDetailModal .status-badge').textContent = status;
  showToast(`Order status updated to ${status}`, 'success');
  loadOrders();
  loadDashboard();
}

function deleteOrderConfirm(id) {
  confirm2('Delete this order?', async () => {
    await DB.deleteOrder(id);
    showToast('Order deleted', 'success');
    loadOrders();
    loadDashboard();
  });
}
