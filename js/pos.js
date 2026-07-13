// POS Module

let posCart = [];
let posCategory = "all";
let posAllItems = [];

async function initPOS() {
  posAllItems = await DB.getMenu();
  await renderPOSCategories();
  renderPOSItems();
  await populatePOSCustomers();
}

async function renderPOSCategories() {
  const apiCats = await DB.getCategories();
  const cats = ["all", ...apiCats];
  const container = document.getElementById("posCategories");
  container.innerHTML = cats
    .map(
      (cat) => `
    <button class="pos-cat-btn ${cat === posCategory ? "active" : ""}"
      onclick="setPOSCategory('${cat}', this)">
      ${cat === "all" ? "All" : cat}
    </button>
  `,
    )
    .join("");
}

function setPOSCategory(cat, btn) {
  posCategory = cat;
  document
    .querySelectorAll(".pos-cat-btn")
    .forEach((b) => b.classList.remove("active"));
  btn.classList.add("active");
  renderPOSItems();
}

function filterPosItems() {
  renderPOSItems();
}
function renderPOSItems() {
  console.log(posAllItems);
  const search =
    document.getElementById("posSearch")?.value.toLowerCase() || "";
  const items = posAllItems.filter((item) => {
    const isAvail = item.available === undefined ? true : item.available == 1;
    const matchCat = posCategory === "all" || item.category === posCategory;
    const matchSearch =
      !search ||
      item.name.toLowerCase().includes(search) ||
      item.category.toLowerCase().includes(search);
    return matchCat && matchSearch;
  });

  const grid = document.getElementById("posItemsGrid");
  if (!items.length) {
    grid.innerHTML =
      '<div class="empty-state" style="grid-column:1/-1;padding:40px 0"><i class="bi bi-search"></i><p>No items found</p></div>';
    return;
  }

  grid.innerHTML = items
    .map((item) => {
      const isAvail = item.available === undefined ? true : item.available == 1;

      return `
    <div class="pos-item-card ${isAvail ? "" : "unavailable"}"
         onclick="addToCart(${item.id})">

      ${!isAvail ? '<div class="unavail-badge">Unavailable</div>' : ""}

      <div class="pos-img-box">
        ${
          item.image
            ? `<img src="uploads/${item.image}">`
            : `<i class="bi bi-image"></i>`
        }
      </div>

      <div class="pos-item-body">

        <div class="pos-item-name">${item.name}</div>

        <div class="pos-item-description">
          ${item.description || ""}
        </div>

        <div class="pos-item-price">
          ${formatCurrency(item.price)}
        </div>

        <div class="pos-item-time">
          <i class="bi bi-clock"></i> ${item.prepTime || 5} min
        </div>

        <button class="add-btn"
          onclick="addToCart(${item.id}); event.stopPropagation()">
          Add
        </button>

        <div class="pos-tags">
          ${(item.tags || "")
            .split(",")
            .map((tag) => tag.trim())
            .filter((tag) => tag.length > 0)
            .map((tag) => `<span>${tag}</span>`)
            .join("")}
        </div>

      </div>

    </div>
    `;
    })
    .join("");
}

async function populatePOSCustomers() {
  const select = document.getElementById("posCustomer");
  if (!select) return;
  const customers = await DB.getCustomers();
  select.innerHTML =
    '<option value="">Walk-in Customer</option>' +
    customers.map((c) => `<option value="${c.id}">${c.name}</option>`).join("");
}

async function addToCart(menuId) {
  const item = await DB.getMenuById(menuId);
  if (!item || parseInt(item.available) === 0) return;

  const existing = posCart.find((c) => parseInt(c.menuId) === parseInt(menuId));
  if (existing) {
    existing.qty++;
    existing.subtotal = existing.price * existing.qty;
  } else {
    posCart.push({
      menuId: parseInt(menuId),
      name: item.name,
      price: parseFloat(item.price),
      qty: 1,
      subtotal: parseFloat(item.price),
    });
  }

  renderCart();
  showToast(`${item.name} added ✓`, "success");
}

function updateCartQty(menuId, delta) {
  const idx = posCart.findIndex((c) => parseInt(c.menuId) === parseInt(menuId));
  if (idx === -1) return;
  posCart[idx].qty += delta;
  if (posCart[idx].qty <= 0) {
    posCart.splice(idx, 1);
  } else {
    posCart[idx].subtotal = posCart[idx].price * posCart[idx].qty;
  }
  renderCart();
}

function clearCart() {
  posCart = [];
  renderCart();
}

function renderCart() {
  const container = document.getElementById("posCartItems");

  if (!posCart.length) {
    container.innerHTML = `
      <div class="cart-empty">
        <i class="bi bi-bag"></i>
        <p>No items added yet</p>
      </div>`;
    updateCartTotals(0, 0);
    return;
  }

  container.innerHTML = posCart
    .map(
      (item) => `
    <div class="cart-item">
      <div class="cart-item-name">${item.name}</div>
      <div class="cart-qty-controls">
        <button class="qty-btn" onclick="updateCartQty(${item.menuId}, -1)">−</button>
        <span class="qty-num">${item.qty}</span>
        <button class="qty-btn" onclick="updateCartQty(${item.menuId}, 1)">+</button>
      </div>
      <div class="cart-item-price">${formatCurrency(item.subtotal)}</div>
    </div>
  `,
    )
    .join("");

  const subtotal = posCart.reduce((s, i) => s + i.subtotal, 0);
  const tax = Math.round(subtotal * 0.05 * 100) / 100;
  updateCartTotals(subtotal, tax);
}

function updateCartTotals(subtotal, tax) {
  document.getElementById("cartSubtotal").textContent =
    formatCurrency(subtotal);
  document.getElementById("cartTax").textContent = formatCurrency(tax);
  document.getElementById("cartTotal").textContent = formatCurrency(
    subtotal + tax,
  );
}

async function placeOrder() {
  if (!posCart.length) {
    showToast("Add items to the cart first", "error");
    return;
  }

  const customerElem = document.getElementById("posCustomer");
  const customerId = customerElem ? parseInt(customerElem.value) || null : null;
  const orderType = document.getElementById("posOrderType").value;
  const subtotal = posCart.reduce((s, i) => s + i.subtotal, 0);
  const tax = Math.round(subtotal * 0.05 * 100) / 100;
  const total = subtotal + tax;
  const customer = customerId ? await DB.getCustomerById(customerId) : null;

  const order = await DB.createOrder({
    customerId,
    customerName: customer ? customer.name : "Walk-in",
    items: posCart.map((i) => ({ ...i })),
    subtotal,
    tax,
    total,
    status: "pending",
    type: orderType,
    payment: currentPayment,
    notes: "",
  });

  if (order && order.orderNumber) {
    showToast(`Order ${order.orderNumber} placed! ☕`, "success");
    clearCart();
    showOrderConfirmation(order);
    loadDashboard();
  } else {
    showToast("Failed to place order", "error");
  }
}

function showOrderConfirmation(order) {
  const body = document.getElementById("orderDetailBody");
  const footer = document.getElementById("orderDetailFooter");

  body.innerHTML = `
    <div style="text-align:center;padding:20px 0">
      <div style="font-size:48px;margin-bottom:12px">✅</div>
      <h3 style="font-family:var(--font-display);color:var(--coffee)">${order.orderNumber}</h3>
      <p style="color:#aaa;margin-top:4px">Order placed successfully</p>
      <div style="margin-top:20px;background:var(--cream);border-radius:12px;padding:16px;text-align:left">
        ${order.items.map((i) => `<div style="display:flex;justify-content:space-between;padding:4px 0;font-size:13px"><span>${i.name} ×${i.qty}</span><span>${formatCurrency(i.subtotal)}</span></div>`).join("")}
        <div style="border-top:1.5px solid var(--cream-2);margin-top:8px;padding-top:8px;display:flex;justify-content:space-between;font-weight:700">
          <span>Total</span><span>${formatCurrency(order.total)}</span>
        </div>
      </div>
    </div>
  `;

  footer.innerHTML = `
    <button class="btn-primary-custom" onclick="bootstrap.Modal.getInstance(document.getElementById('orderDetailModal')).hide()">
      Done
    </button>
    <button class="btn-secondary-custom" onclick="showPage('orders');bootstrap.Modal.getInstance(document.getElementById('orderDetailModal')).hide()">
      View Orders
    </button>
  `;

  new bootstrap.Modal(document.getElementById("orderDetailModal")).show();
}
