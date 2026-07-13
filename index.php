<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cafelio — Cafe Management</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&family=DM+Mono:wght@400;500&display=swap"
    rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/base.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/layout.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/components.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/auth.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/dashboard.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/orders.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/menu.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/users.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="css/modals.css?v=<?= time() ?>" />
</head>

<body>

  <!-- AUTH OVERLAY -->
   <div id="authOverlay" class="auth-overlay">
    
    <div class="auth-left-wrap">
      <div class="auth-panel">
        <div class="auth-brand">
        <img src="img/logo.png" alt="Logo" style="height: 165px; width: auto; margin-bottom: 5px; filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.1)); position: relative; left: -2px;" />
        <p>CAFE MANAGEMENT SYSTEM</p>
      </div>

        <!-- LOGIN FORM -->
        <div id="loginForm" class="auth-form active">
          <div class="auth-header-text">
            <h2>Welcome back!</h2>
            <p>Glad to see you again. Let's get started.</p>
          </div>

          <div class="auth-tabs w-100 mb-4" role="group">
            <input type="radio" class="btn-check" name="loginType" id="typeCustomer" value="customer" checked
              autocomplete="off" onchange="toggleAuthVisual('customer')">
            <label for="typeCustomer"><i class="bi bi-person-fill" style="margin-right: 6px;"></i>Customer</label>

            <input type="radio" class="btn-check" name="loginType" id="typeStaff" value="staff" autocomplete="off"
              onchange="toggleAuthVisual('staff')">
            <label for="typeStaff"><i class="bi bi-shield-lock" style="margin-right: 6px;"></i>Admin</label>
          </div>

          <div class="form-group mb-3 position-relative">
            <div class="input-icon-wrap">
              <i class="bi bi-envelope-fill"></i>
              <input type="text" id="loginUser" class="form-control" placeholder="Email / Username" autocomplete="off" />
            </div>
          </div>

          <div class="form-group mb-4 position-relative">
            <div class="input-icon-wrap">
              <i class="bi bi-lock-fill"></i>
              <input type="password" id="loginPass" class="form-control" placeholder="Password" autocomplete="off" />
              <i class="bi bi-eye-slash toggle-password" style="position: absolute; right: 16px; left: auto; cursor: pointer; opacity: 0.5;"></i>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check custom-checkbox-wrap">
              <input class="form-check-input custom-checkbox" type="checkbox" id="rememberMe" checked>
              <label class="form-check-label" for="rememberMe"
                style="text-transform:none; font-size:13px; font-weight:700; color:#3e2723; padding-top:2px;">Remember Me</label>
            </div>
            <a href="#" class="forgot-password" id="forgotPasswordLink" onclick="showForgotPassword()" style="font-size: 12px; font-weight: 700; color: #8c7362; text-decoration: none;">Forgot Password?</a>
          </div>

          <button class="btn-primary-custom w-100 btn-login-submit" onclick="doLogin()">Sign In <i class="bi bi-arrow-right" style="margin-left: 8px;"></i></button>

          <div class="auth-divider-wrap my-4" style="display: flex; align-items: center; text-align: center; color: #8c7362; font-size: 12px;">
            <div style="flex: 1; border-top: 1px solid rgba(139, 94, 52, 0.2);"></div>
            <span style="padding: 0 10px;">New here? <a href="#" onclick="showRegister()" style="color: #4a3424; font-weight: 800; text-decoration: none;">Create account</a></span>
            <div style="flex: 1; border-top: 1px solid rgba(139, 94, 52, 0.2);"></div>
          </div>

          <div class="demo-hint" style="background:transparent; font-size:12px; margin-top:0;">Demo: admin / admin123
          </div>
        </div>

        <!-- REGISTER FORM -->
        <div id="registerForm" class="auth-form">
          <div class="auth-header-text">
            <h2>Create account</h2>
            <p>Join us and start your journey.</p>
          </div>
          <div class="d-flex btn-group w-100 mb-3" role="group">
            <input type="radio" class="btn-check" name="regType" id="regTypeCustomer" value="customer" checked
              onchange="toggleRegRole()" autocomplete="off">
            <label class="btn btn-outline-secondary" for="regTypeCustomer">Customer</label>

            <input type="radio" class="btn-check" name="regType" id="regTypeStaff" value="staff"
              onchange="toggleRegRole()" autocomplete="off">
            <label class="btn btn-outline-secondary" for="regTypeStaff">Staff</label>
          </div>
          <div class="form-group mb-3 d-none" id="regRoleGroup">
            <label>Role</label>
            <select id="regRole" class="form-select">
              <option value="admin" selected>Admin</option>
            </select>
          </div>
          <div class="form-group mb-3">
            <label>Full Name</label>
            <input type="text" id="regName" class="form-control" placeholder="ENTER NAME" />
          </div>
          <div class="form-group mb-3">
            <label>Email Address</label>
            <input type="email" id="regEmail" class="form-control" placeholder="Enter Gmail" />
          </div>
          <div class="form-group mb-3">
            <label>Password</label>
            <input type="password" id="regPass" class="form-control" placeholder="Password" />
          </div>
          <div class="form-group mb-3">
            <label>Phone</label>
            <input type="text" id="regPhone" class="form-control" placeholder="+91-------" />
          </div>
          <button class="btn-primary-custom w-100" onclick="doRegister()">Register</button>
          <p class="auth-switch mt-3">Already have an account? <a href="#" onclick="showLogin()">Sign in</a></p>
        </div>

        <!-- OTP Form -->
        <div id="otpForm" class="auth-form">
          <h2 style="margin-bottom: 8px;">Verify Email</h2>
          <p style="font-size: 13px; color: var(--caramel-dark); margin-bottom: 24px;">Enter the 6-digit code sent to your
            email. Expires in 10 minutes.</p>

          <div class="form-group mb-4">
            <label>6-Digit Code</label>
            <input type="text" id="otpCode" class="form-control" placeholder="ENTER OTP" maxlength="6"
              style="font-size: 24px; letter-spacing: 4px; text-align: center;" />
          </div>

          <button class="btn-primary-custom w-100" style="justify-content:center;" onclick="verifyOTP()">Verify & Complete</button>
          <p class="auth-switch mt-3"><a href="#" onclick="showRegister()">Back to Registration</a></p>
        </div>

        <!-- FORGOT PASSWORD FORM -->
        <div id="forgotPasswordForm" class="auth-form">
          <div class="auth-header-text">
            <h2>Forgot Password</h2>
            <p>Enter your email to receive a reset code.</p>
          </div>
          
          <div class="form-group mb-4 position-relative">
            <div class="input-icon-wrap">
              <i class="bi bi-envelope-fill"></i>
              <input type="text" id="forgotEmail" class="form-control" placeholder="Email / Username" />
            </div>
          </div>
          <button class="btn-primary-custom w-100 btn-login-submit" onclick="doForgotPassword()">Send Reset Code</button>
          <p class="auth-switch mt-3" style="text-align: center;"><a href="#" onclick="showLogin()" style="font-weight: 700; color: #8B5A2B; text-decoration: none;">Back to Login</a></p>
        </div>

        <!-- RESET PASSWORD FORM -->
        <div id="resetPasswordForm" class="auth-form">
          <div class="auth-header-text">
            <h2>Reset Password</h2>
            <p>Enter the 6-digit code and your new password.</p>
          </div>
          <div class="form-group mb-3 position-relative">
            <div class="input-icon-wrap">
              <i class="bi bi-123" style="position: absolute; left: 16px; color: #8B5A2B; font-size: 16px; opacity: 0.8;"></i>
              <input type="text" id="resetOtp" class="form-control" placeholder="6-Digit Code" maxlength="6" style="letter-spacing: 2px; text-align: center;" />
            </div>
          </div>
          <div class="form-group mb-4 position-relative">
            <div class="input-icon-wrap">
              <i class="bi bi-lock-fill"></i>
              <input type="password" id="resetPass" class="form-control" placeholder="New Password" />
              <i class="bi bi-eye-slash toggle-password" style="position: absolute; right: 16px; left: auto; cursor: pointer; opacity: 0.5;"></i>
            </div>
          </div>
          <button class="btn-primary-custom w-100 btn-login-submit" onclick="doResetPassword()">Reset & Login</button>
          <p class="auth-switch mt-3" style="text-align: center;"><a href="#" onclick="showLogin()" style="font-weight: 700; color: #8B5A2B; text-decoration: none;">Cancel</a></p>
        </div>
      </div>
    </div>

     <div class="auth-visual">
      <!-- Customer Visual -->
      <div id="visualCustomer" class="visual-content active-visual">
        <img src="img/homepage.png" class="auth-bg-img" alt="Customer Area" />
        <div class="visual-overlay"></div>
        <div class="visual-text">
          <h2 class="hero-title" style="position: relative;">Sip. Order. Relax.<i class="bi bi-cup-hot-fill" style="position: absolute; margin-left: 15px; color: #fdfaf6; font-size: 0.7em; top: 15%;"></i></h2>
          <p class="mb-5" style="font-style:italic; font-weight:400; font-size: 26px; color: #fcebd5; margin-bottom: 4px; font-family: var(--font-display); text-shadow: 0 2px 4px rgba(0,0,0,0.4);">Your Café Experience Starts Here.</p>
          
          <div class="visual-icons">
            <div class="v-icon">
              <i class="bi bi-clipboard2-check-fill"></i>
              <div class="v-text">
                <span class="v-title">Orders</span>
                <span class="v-sub">Manage efficiently</span>
              </div>
            </div>
            <div class="v-divider"></div>
            <div class="v-icon">
              <i class="bi bi-bell-fill"></i>
              <div class="v-text">
                <span class="v-title">Menu</span>
                <span class="v-sub">Update with ease</span>
              </div>
            </div>
            </div>
        </div>
      </div>

      <!-- Admin Visual -->
      <div id="visualStaff" class="visual-content">
        <img src="img/adminlogin.png" class="auth-bg-img" alt="Admin Area" />
        <div class="visual-overlay"></div>
        <div class="visual-text">
          <h2 class="hero-title" style="position: relative;">Your cafe,<i class="bi bi-shop" style="position: absolute; margin-left: 15px; color: #fdfaf6; font-size: 0.7em; top: 15%;"></i></h2>
          <p class="mb-5" style="font-style:italic; font-weight:400; font-size: 26px; color: #fcebd5; margin-bottom: 4px; font-family: var(--font-display); text-shadow: 0 2px 4px rgba(0,0,0,0.4);">fully managed.</p>
          
          <div class="visual-icons">
            <div class="v-icon">
              <i class="bi bi-clipboard2-check-fill"></i>
              <div class="v-text">
                <span class="v-title">Orders</span>
                <span class="v-sub">Manage efficiently</span>
              </div>
            </div>
            <div class="v-divider"></div>
            <div class="v-icon">
              <i class="bi bi-bell-fill"></i>
              <div class="v-text">
                <span class="v-title">Menu</span>
                <span class="v-sub">Update with ease</span>
              </div>
            </div>
            </div>
        </div>
      </div>
    </div>
  </div> 

<!-- MAIN APP -->
  <div id="mainApp" style="display:none;">

    <!-- SIDEBAR -->
    <nav id="sidebar">
      <div class="sidebar-brand" style="justify-content: center; padding: 24px 20px 20px;">
        <img src="img/logo.png" alt="Logo" style="height: 120px; width: auto; margin: -20px 0; filter: brightness(1.2) drop-shadow(0 0 4px #faf6f0) drop-shadow(0 0 10px rgba(250, 246, 240, 0.8));" />
      </div>
      <ul class="sidebar-nav">
        <li class="staff-only"><a href="javascript:void(0)" class="nav-link active" onclick="showPage('dashboard')"><i
              class="bi bi-grid-1x2"></i><span>Dashboard</span></a></li>
        <li class="staff-only"><a href="javascript:void(0)" class="nav-link" onclick="showPage('orders')"><i
              class="bi bi-receipt"></i><span>Orders</span><span class="badge-count" id="pendingBadge">0</span></a></li>
        <li class="staff-only"><a href="javascript:void(0)" class="nav-link" onclick="showPage('pos')"><i
              class="bi bi-cart3"></i><span>Point of Sale</span></a></li>
        <li class="staff-only"><a href="javascript:void(0)" class="nav-link" onclick="showPage('menu')"><i
              class="bi bi-journal-text"></i><span>Menu</span></a></li>
        <li class="staff-only"><a href="javascript:void(0)" class="nav-link" onclick="showPage('users')"><i
              class="bi bi-person-gear"></i><span>Staff</span></a></li>

        <li class="customer-only" style="display:none;"><a href="javascript:void(0)" class="nav-link" onclick="showPage('pos')"><i
              class="bi bi-cup-hot"></i><span>Order Now</span></a></li>
        <li class="customer-only" style="display:none;"><a href="javascript:void(0)" class="nav-link" onclick="showPage('orders')"><i
              class="bi bi-receipt"></i><span>My Orders</span></a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="user-info" id="sidebarUser">
          <div class="user-avatar" id="avatarInitial"><img src="img/user_avatar.png" alt="User" style="width:100%; height:100%; border-radius:50%; object-fit:cover;"></div>
          <div>
            <div class="user-name" id="sidebarUserName">Admin</div>
            <div class="user-role" id="sidebarUserRole">Administrator</div>
          </div>
        </div>
        <button class="btn-logout" onclick="doLogout()"><i class="bi bi-box-arrow-right"></i></button>
      </div>
    </nav>

    <!-- TOPBAR -->
    <div id="topbar">
      <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
      <div class="topbar-title" id="pageTitle">Dashboard</div>
      <div class="topbar-actions">
        <div class="clock" id="liveClock">--:--</div>
        <button class="btn-icon" onclick="showPage('pos')" title="New Order"><i class="bi bi-plus-circle"></i></button>
      </div>
    </div>

    <!-- PAGE CONTAINER -->
    <main id="pageContainer">

      <!-- DASHBOARD PAGE -->
      <div id="page-dashboard" class="page active">
        <div class="page-header">
          <div></div>
          <p id="dashGreeting">Good morning!</p>
        </div>
        <div class="stats-grid">
          <div class="stat-card" style="--accent:#c8a26b">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-body">
              <div class="stat-value" id="statOrders">0</div>
              <div class="stat-label">Orders Today</div>
              <div class="stat-sub" id="statOrdersSub">Loading...</div>
            </div>
          </div>
          <div class="stat-card" style="--accent:#5a9e7a">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-body">
              <div class="stat-value" id="statRevenue">₹0</div>
              <div class="stat-label">Revenue Today</div>
              <div class="stat-sub" id="statRevenueSub">Loading...</div>
            </div>
          </div>
          <div class="stat-card" style="--accent:#e07b54">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-body">
              <div class="stat-value" id="statPending">0</div>
              <div class="stat-label">Pending Orders</div>
              <div class="stat-sub">Awaiting preparation</div>
            </div>
          </div>

        </div>

        <div class="row g-4 mt-2">
          <div class="col-lg-7">
            <div class="card-panel">
              <div class="panel-header">
                <h3>Recent Orders</h3>
                <button class="btn-text" onclick="showPage('orders')">View all →</button>
              </div>
              <div id="recentOrdersList" class="recent-list"></div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="card-panel">
              <div class="panel-header">
                <h3>Top Items Today</h3>
              </div>
              <div id="topItemsList" class="top-items-list"></div>
            </div>
            <div class="card-panel mt-4">
              <div class="panel-header">
                <h3>Quick Actions</h3>
              </div>
              <div class="quick-actions">
                <button class="qa-btn" onclick="showPage('pos')"><i class="bi bi-cart-plus"></i>New Order</button>
                <button class="qa-btn" onclick="showPage('menu');showMenuModal()"><i class="bi bi-plus-square"></i>Add
                  Item</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ORDERS PAGE -->
      <div id="page-orders" class="page">
        <div class="page-header">
          <div></div>
          <div class="header-actions">
            <div class="filter-tabs" id="orderFilterTabs">
              <button class="filter-tab active" onclick="filterOrders('all',this)">All</button>
              <button class="filter-tab" onclick="filterOrders('pending',this)">Pending</button>
              <button class="filter-tab" onclick="filterOrders('preparing',this)">Preparing</button>
              <button class="filter-tab" onclick="filterOrders('ready',this)">Ready</button>
              <button class="filter-tab" onclick="filterOrders('completed',this)">Completed</button>
            </div>
          </div>
        </div>
        <div id="ordersTable" class="orders-table-wrap"></div>
      </div>

      <!-- POS PAGE -->
      <div id="page-pos" class="page">
        <div class="pos-layout">
          <div class="pos-menu-section">
            <div class="customer-top-bar">
              <div class="pos-categories" id="posCategories"><button class="add-btn">Add</button></div>
              <div class="pos-search">
                <i class="bi bi-search"></i>
                <input type="text" id="posSearch" placeholder="Search" oninput="filterPosItems()" />
              </div>
            </div>
            <div class="pos-items-grid" id="posItemsGrid"></div>
          </div>
          <div class="pos-cart-section">
            <div class="pos-cart-header">
              <h3>Current Order</h3>
              <div class="order-meta staff-only">
                <select id="posOrderType" class="form-select form-select-sm">
                  <option value="dine-in">Dine-in</option>
                  <option value="takeaway">Takeaway</option>
                </select>
              </div>
            </div>
            <div class="pos-cart-items" id="posCartItems">
              <div class="cart-empty">
                <i class="bi bi-bag"></i>
                <p>No items added yet</p>
              </div>
            </div>
            <div class="pos-cart-footer">
              <div class="cart-totals">
                <div class="total-row"><span>Subtotal</span><span id="cartSubtotal">₹0.00</span></div>
                <div class="total-row"><span>Tax (5%)</span><span id="cartTax">₹0.00</span></div>
                <div class="total-row total-final"><span>Total</span><span id="cartTotal">₹0.00</span></div>
              </div>
              <div class="payment-section">
                <label>Payment Method</label>
                <div class="payment-methods">
                  <button class="pay-method active" onclick="selectPayment('cash',this)"><i
                      class="bi bi-cash"></i>Cash</button>
                  <button class="pay-method" onclick="selectPayment('card',this)"><i
                      class="bi bi-credit-card"></i>Card</button>
                  <button class="pay-method" onclick="selectPayment('upi',this)"><i class="bi bi-phone"></i>UPI</button>
                </div>
              </div>
              <div class="cart-actions">
                <button class="btn-secondary-custom" onclick="clearCart()"><i class="bi bi-trash"></i> Clear</button>
                <button class="btn-primary-custom flex-grow-1" onclick="placeOrder()"><i
                    class="bi bi-check2-circle"></i> Place Order</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- MENU PAGE -->
      <div id="page-menu" class="page">
        <div class="page-header">
          <div></div>
          <button class="btn-primary-custom" onclick="showMenuModal()"><i class="bi bi-plus"></i> Add Item</button>
        </div>
        <div class="menu-filters mb-3">
          <div class="filter-tabs" id="menuCategoryTabs">
            <button class="filter-tab active" onclick="filterMenu('all',this)">All</button>
          </div>
          <input type="text" class="search-input" id="menuSearch" placeholder="Search items…" oninput="searchMenu()" />
        </div>
        <div id="menuGrid" class="menu-grid"></div>
      </div>



      <!-- USERS PAGE -->
      <div id="page-users" class="page">
        <div class="page-header">
          <div></div>
          <button class="btn-primary-custom" onclick="showUserModal()"><i class="bi bi-plus"></i> Add Staff</button>
        </div>
        <div id="usersGrid" class="users-grid"></div>
      </div>



    </main>
  </div>

  <!-- MODALS -->

  <!-- Menu Item Modal -->
  <div class="modal fade" id="menuModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content custom-modal">
        <div class="modal-header">
          <h5 class="modal-title" id="menuModalTitle">Add Menu Item</h5>
          <button type="button" class="btn-close-custom" data-bs-dismiss="modal">×</button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="menuItemId" />
          <div class="row g-3">
            <div class="col-12">
              <label>Item Name *</label>
              <input type="text" id="miName" class="form-control" placeholder="Cappuccino" />
            </div>
            <div class="col-6">
              <label>Category *</label>
              <select id="miCategory" class="form-select">
                <option value="Coffee">Coffee</option>
                <option value="Tea">Tea</option>
                <option value="Cold Drinks">Cold Drinks</option>
                <option value="Food">Food</option>
                <option value="Desserts">Desserts</option>
                <option value="Snacks">Snacks</option>
                <option value="Salads">Salads</option>
                <option value="Pizza">Pizza</option>
              </select>
            </div>
            <div class="col-6">
              <label>Price (₹) *</label>
              <input type="number" id="miPrice" class="form-control" placeholder="150" min="0" step="0.01" />
            </div>
            <div class="col-12">
              <label>Menu Image</label>
              <input type="file" id="miImage" class="form-control" accept="image/*" />
            </div>
            <div class="col-12">
              <label>Description</label>
              <textarea id="miDesc" class="form-control" rows="2"
                placeholder="Rich espresso with steamed milk…"></textarea>
            </div>
            <div class="col-6">
              <label>Prep Time (min)</label>
              <input type="number" id="miPrepTime" class="form-control" placeholder="5" min="1" />
            </div>
            <div class="col-6">
              <label>Status</label>
              <select id="miAvailable" class="form-select">
                <option value="1">Available</option>
                <option value="0">Unavailable</option>
              </select>
            </div>
            <div class="col-12">
              <label>Tags (comma-separated)</label>
              <input type="text" id="miTags" class="form-control" placeholder="hot, bestseller, vegetarian" />
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn-secondary-custom" data-bs-dismiss="modal">Cancel</button>
          <button class="btn-primary-custom" onclick="saveMenuItem()">Save Item</button>
        </div>
      </div>
    </div>
  </div>



  <!-- Staff Modal -->
  <div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content custom-modal">
        <div class="modal-header">
          <h5 class="modal-title" id="userModalTitle">Add Staff Member</h5>
          <button type="button" class="btn-close-custom" data-bs-dismiss="modal">×</button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="staffId" />
          <div class="row g-3">
            <div class="col-12">
              <label>Full Name *</label>
              <input type="text" id="sName" class="form-control" />
            </div>
            <div class="col-6">
              <label>Username *</label>
              <input type="text" id="sUsername" class="form-control" />
            </div>
            <div class="col-6">
              <label>Password *</label>
              <div class="input-icon-wrap position-relative d-flex align-items-center">
                <input type="password" id="sPassword" class="form-control" />
                <i class="bi bi-eye-slash toggle-password" style="position: absolute; right: 16px; cursor: pointer; opacity: 0.5;"></i>
              </div>
            </div>
            <div class="col-6">
              <label>Role</label>
              <select id="sRole" class="form-select">
                <option value="admin" selected>Admin</option>
              </select>
            </div>
            <div class="col-6">
              <label>Phone</label>
              <input type="text" id="sPhone" class="form-control" />
            </div>
            <div class="col-12 d-flex flex-column align-items-center">
              <label class="w-100 text-start">Profile Image</label>
              <div class="user-avatar-wrap mt-2" style="position:relative; width: 64px; height: 64px; cursor: pointer; flex-shrink:0;">
                <label for="sImage" style="cursor: pointer; display:block; width:100%; height:100%; margin:0;">
                  <div class="user-avatar" id="sImagePreview" style="width:100%; height:100%; background:var(--caramel); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:24px; font-weight:700; overflow:hidden;">
                    <i class="bi bi-person"></i>
                  </div>
                  <div class="avatar-edit-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); border-radius:50%; display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                    <i class="bi bi-camera-fill" style="color:#fff; font-size:18px;"></i>
                  </div>
                </label>
                <input type="file" id="sImage" accept="image/*" style="display:none;" onchange="updateStaffImagePreview(this)">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn-secondary-custom" data-bs-dismiss="modal">Cancel</button>
          <button class="btn-primary-custom" onclick="saveUser()">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Order Detail Modal -->
  <div class="modal fade" id="orderDetailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content custom-modal">
        <div class="modal-header">
          <h5 class="modal-title">Order Details</h5>
          <button type="button" class="btn-close-custom" data-bs-dismiss="modal">×</button>
        </div>
        <div class="modal-body" id="orderDetailBody"></div>
        <div class="modal-footer" id="orderDetailFooter"></div>
      </div>
    </div>
  </div>

  <!-- TOAST -->
  <div id="toastContainer" class="toast-container"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="js/ajax.js?v=<?= time() ?>"></script>
  <script src="js/db.js?v=<?= time() ?>"></script>
  <script src="js/auth.js?v=<?= time() ?>"></script>
  <script src="js/menu.js?v=<?= time() ?>"></script>
  <script src="js/orders.js?v=<?= time() ?>"></script>
  <script src="js/pos.js?v=<?= time() ?>"></script>
  <script src="js/users.js?v=<?= time() ?>"></script>
  <script src="js/dashboard.js?v=<?= time() ?>"></script>
  <script src="js/app.js?v=<?= time() ?>"></script>
</body>

</html>