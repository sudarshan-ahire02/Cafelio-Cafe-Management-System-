// Menu Module

let menuFilter = 'all';

async function loadMenu() {
  const menu = await DB.getMenu();
  await renderMenuCategoryTabs();
  renderMenuGrid(menu);
}

async function renderMenuCategoryTabs() {
  const cats = ['all', ...(await DB.getCategories())];
  const tabs = document.getElementById('menuCategoryTabs');
  tabs.innerHTML = cats.map(cat => `
    <button class="filter-tab ${cat === menuFilter ? 'active' : ''}"
      onclick="filterMenu('${cat}', this)">
      ${cat === 'all' ? 'All' : cat}
    </button>
  `).join('');
}

function filterMenu(cat, btn) {
  menuFilter = cat;
  document.querySelectorAll('#menuCategoryTabs .filter-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  searchMenu();
}

async function searchMenu() {
  const search = document.getElementById('menuSearch')?.value.toLowerCase() || '';
  const all = await DB.getMenu();
  const filtered = all.filter(item => {
    const matchCat = menuFilter === 'all' || item.category === menuFilter;
    const matchSearch = !search ||
      item.name.toLowerCase().includes(search) ||
      item.description?.toLowerCase().includes(search) ||
      item.tags?.toLowerCase().includes(search);
    return matchCat && matchSearch;
  });
  renderMenuGrid(filtered);
}

function renderMenuGrid(items) {
  const grid = document.getElementById('menuGrid');
  if (!items.length) {
    grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1"><i class="bi bi-journal-text"></i><p>No items found</p></div>';
    return;
  }

  grid.innerHTML = items.map(item => `
    <div class="menu-card">
      ${!parseInt(item.available) ? '<div class="unavail-badge">Unavailable</div>' : ''}
      <div class="menu-card-header" style="padding:10px;overflow:hidden;background:#fff;border-radius:16px 16px 0 0;height:160px;display:flex;align-items:center;justify-content:center;">
        ${item.image ? `<img src="uploads/${item.image}" style="width:100%;height:100%;object-fit:contain;">` : `<i class="bi bi-image" style="font-size:48px;color:rgba(200,162,107,0.3);"></i>`}
      </div>
      <div class="menu-card-body">
        <div class="menu-card-name">${item.name}</div>
        <div class="menu-card-cat">${item.category}</div>
        ${item.description ? `<div class="menu-card-desc">${item.description}</div>` : ''}
        <div class="menu-card-price">${formatCurrency(item.price)}</div>
        ${item.tags ? `
          <div style="margin-top:8px;display:flex;flex-wrap:wrap;gap:4px">
            ${item.tags.split(',').map(t => t.trim()).filter(Boolean).map(t => `
              <span style="background:var(--cream-2);border-radius:20px;padding:2px 8px;font-size:11px;color:var(--caramel-dark)">${t}</span>
            `).join('')}
          </div>` : ''}
      </div>
      <div class="menu-card-footer">
        <div class="availability-toggle" onclick="toggleAvailability(${item.id})">
          <div class="toggle-switch ${parseInt(item.available) ? 'on' : ''}"></div>
          <span>${parseInt(item.available) ? 'Available' : 'Unavailable'}</span>
        </div>
        <button class="btn-edit" onclick="editMenuItem(${item.id})" title="Edit"><i class="bi bi-pencil"></i></button>
        <button class="btn-delete" onclick="deleteMenuItemConfirm(${item.id})" title="Delete"><i class="bi bi-trash"></i></button>
      </div>
    </div>
  `).join('');
}

async function toggleAvailability(id) {
  const item = await DB.getMenuById(id);
  if (!item) return;
  await DB.updateMenuItem(id, { available: parseInt(item.available) ? 0 : 1 });
  loadMenu();
  showToast(`${item.name} marked ${parseInt(item.available) ? 'unavailable' : 'available'}`, 'success');
}

async function showMenuModal(id = null) {
  document.getElementById('menuModalTitle').textContent = id ? 'Edit Menu Item' : 'Add Menu Item';
  document.getElementById('menuItemId').value = id || '';

  if (id) {
    const item = await DB.getMenuById(id);
    document.getElementById('miName').value = item.name;
    document.getElementById('miCategory').value = item.category;
    document.getElementById('miPrice').value = item.price;
    document.getElementById('miDesc').value = item.description || '';
    document.getElementById('miPrepTime').value = item.prepTime || 5;
    document.getElementById('miAvailable').value = item.available;
    document.getElementById('miTags').value = item.tags || '';
  } else {
    document.getElementById('miName').value = '';
    document.getElementById('miCategory').value = 'Coffee';
    document.getElementById('miPrice').value = '';
    document.getElementById('miDesc').value = '';
    document.getElementById('miPrepTime').value = '';
    document.getElementById('miAvailable').value = '1';
    document.getElementById('miTags').value = '';
  }
  document.getElementById('miImage').value = '';

  new bootstrap.Modal(document.getElementById('menuModal')).show();
}

function editMenuItem(id) { showMenuModal(id); }

async function saveMenuItem() {
  const name = document.getElementById('miName').value.trim();
  const category = document.getElementById('miCategory').value;
  const price = parseFloat(document.getElementById('miPrice').value);

  if (!name || isNaN(price)) { showToast('Name and valid price are required', 'error'); return; }

  let data;
  const imageFile = document.getElementById('miImage').files[0];
  
  if (imageFile) {
    data = new FormData();
    data.append('name', name);
    data.append('category', category);
    data.append('price', price);
    data.append('description', document.getElementById('miDesc').value.trim());
    data.append('prepTime', parseInt(document.getElementById('miPrepTime').value) || 5);
    data.append('available', parseInt(document.getElementById('miAvailable').value));
    data.append('tags', document.getElementById('miTags').value.trim());
    data.append('image', imageFile);
  } else {
    data = {
      name, category, price,
      description: document.getElementById('miDesc').value.trim(),
      prepTime: parseInt(document.getElementById('miPrepTime').value) || 5,
      available: parseInt(document.getElementById('miAvailable').value),
      tags: document.getElementById('miTags').value.trim()
    };
  }

  const id = parseInt(document.getElementById('menuItemId').value) || null;
  if (id) {
    await DB.updateMenuItem(id, data);
    showToast('Menu item updated', 'success');
  } else {
    await DB.createMenuItem(data);
    showToast('Menu item added', 'success');
  }

  bootstrap.Modal.getInstance(document.getElementById('menuModal')).hide();
  loadMenu();
}

function deleteMenuItemConfirm(id) {
  confirm2('Delete this item from the menu?', async () => {
    await DB.deleteMenuItem(id);
    showToast('Item removed from menu', 'success');
    loadMenu();
  });
}
