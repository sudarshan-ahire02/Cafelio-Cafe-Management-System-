// Main App Controller

let currentUser = null;
let currentPayment = 'cash';
let sidebarOpen = false;

document.addEventListener('DOMContentLoaded', async () => {
  // check session
  let session = Auth.getSession();
  if (session) {
    document.getElementById('authOverlay').style.display = 'none';
    document.getElementById('mainApp').style.display = 'block';
  }

  await DB.init();

  if (!session) {
    session = await Auth.checkAutoLogin();
  }
  if (session) {
    initApp(session);
  }

  setInterval(updateClock, 1000);
  updateClock();
});

function initApp(user) {
  currentUser = user;
  document.getElementById('authOverlay').style.display = 'none';
  document.getElementById('mainApp').style.display = 'block';

  document.getElementById('sidebarUserName').textContent = user.name;
  document.getElementById('sidebarUserRole').textContent = user.role;
  if (user.image) {
    document.getElementById('avatarInitial').innerHTML = '<img src="' + user.image + '" alt="User" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">';
  } else {
    document.getElementById('avatarInitial').innerHTML = '<i class="bi bi-person"></i>';
  }

  updateGreeting();

  let defaultPage = user.role === 'customer' ? 'pos' : 'dashboard';

  if (user.role === 'customer') {
    document.querySelectorAll('.staff-only').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.customer-only').forEach(el => el.style.display = 'block');
    
    const custSelect = document.getElementById('posCustomer');
    if(custSelect) custSelect.parentElement.style.display = 'none';
    
    const newOrderBtn = document.querySelector('.topbar-actions .btn-icon');
    if(newOrderBtn) newOrderBtn.style.display = 'none';
  } else {
    document.querySelectorAll('.staff-only').forEach(el => el.style.display = 'block');
    document.querySelectorAll('.customer-only').forEach(el => el.style.display = 'none');
    
    const newOrderBtn = document.querySelector('.topbar-actions .btn-icon');
    if(newOrderBtn) newOrderBtn.style.display = 'inline-block';

    if (user.role === 'barista') {
      document.querySelector('[onclick="showPage(\'users\')"]')?.closest('li')?.style.setProperty('display', 'none');
    }
  }

  const hash = window.location.hash.substring(1);
  const validPages = ['dashboard', 'orders', 'pos', 'menu', 'customers', 'users', 'reports'];
  
  if (hash && validPages.includes(hash)) {
    if (user.role === 'customer' && !['pos', 'orders'].includes(hash)) {
      showPage(defaultPage);
    } else if (user.role === 'barista' && hash === 'users') {
      showPage(defaultPage);
    } else {
      showPage(hash);
    }
  } else {
    showPage(defaultPage);
  }
}

function showPage(page) {
  window.location.hash = page;

  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById(`page-${page}`)?.classList.add('active');

  document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
    link.classList.remove('active');
    if (link.getAttribute('onclick')?.includes(`'${page}'`)) link.classList.add('active');
  });

  const titles = {
    dashboard: 'Dashboard', orders: 'Orders', pos: 'Point of Sale',
    menu: 'Menu Management', customers: 'Customers', users: 'Staff',
    reports: 'Reports & Analytics'
  };
  document.getElementById('pageTitle').textContent = titles[page] || page;

  switch (page) {
    case 'dashboard': loadDashboard(); break;
    case 'orders': loadOrders('all'); break;
    case 'pos': initPOS(); break;
    case 'menu': loadMenu(); break;
    case 'customers': loadCustomers(); break;
    case 'users': loadUsers(); break;
    case 'reports': loadReports(); break;
  }

  if (window.innerWidth <= 800) {
    document.getElementById('sidebar').classList.remove('open');
  }
}

function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  sb.classList.toggle('open');
}
// clock 
function updateClock() {
  const now = new Date();
  let h = now.getHours();
  const m = String(now.getMinutes()).padStart(2, '0');
  const ampm = h >= 12 ? 'PM' : 'AM';
  h = h % 12;
  h = h ? h : 12;
  const hStr = String(h).padStart(2, '0');
  const el = document.getElementById('liveClock');
  if (el) el.innerHTML = `<i class="bi bi-clock-history"></i> <span>${hStr}:${m}</span> <span style="font-size:11px;opacity:0.8;font-weight:600;margin-left:2px">${ampm}</span>`;
}

function updateGreeting() {
  const h = new Date().getHours();
  const greet = h < 12 ? 'Good morning' : h < 17 ? 'Good afternoon' : 'Good evening';
  const el = document.getElementById('dashGreeting');
  if (el) el.textContent = `${greet}, ${currentUser?.name?.split(' ')[0]}! ☕`;
}

function showToast(msg, type = 'info') {
  const icons = { success: '✓', error: '✗', info: 'ℹ' };
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = `toast-item ${type}`;
  toast.innerHTML = `<span>${icons[type] || 'ℹ'}</span><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(8px)';
    toast.style.transition = '.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

function selectPayment(method, btn) {
  currentPayment = method;
  document.querySelectorAll('.pay-method').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}

function formatCurrency(amount) {
  return '₹' + Number(amount).toFixed(2);
}

function formatDate(isoString) {
  return new Date(isoString).toLocaleString('en-IN', {
    day: '2-digit', month: 'short', year: 'numeric',
    hour: '2-digit', minute: '2-digit'
  });
}

function formatDateShort(isoString) {
  return new Date(isoString).toLocaleString('en-IN', {
    day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit'
  });
}

function categoryEmoji(cat) {
  const map = { Coffee: '☕', Tea: '🍵', 'Cold Drinks': '🥤', Food: '🥪', Desserts: '🍰', Snacks: '🥨' };
  return map[cat] || '🍽️';
}

function confirm2(msg, onYes) {
  if (confirm(msg)) onYes();
}

function updateSidebarAvatar(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('avatarInitial').innerHTML = '<img src="' + e.target.result + '" alt="User" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

