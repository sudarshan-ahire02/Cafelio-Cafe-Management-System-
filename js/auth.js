// auth logic

const Auth = {
  SESSION_KEY: "bc_session",
  COOKIE_KEY: "bc_remember",

  getSession() {
    try {
      return JSON.parse(sessionStorage.getItem(this.SESSION_KEY));
    } catch {
      return null;
    }
  },

  setSession(user) {
    const s = {
      id: user.id,
      name: user.name,
      username: user.username,
      role: user.role,
      image: user.image,
    };
    sessionStorage.setItem(this.SESSION_KEY, JSON.stringify(s));
  },

  clearSession() {
    sessionStorage.removeItem(this.SESSION_KEY);
    this.clearCookie();
  },

  setCookie(username, days = 30) {
    const expires = new Date(Date.now() + days * 864e5).toUTCString();
    document.cookie = `${this.COOKIE_KEY}=${username}; expires=${expires}; path=/`;
  },

  getCookie() {
    const match = document.cookie.match(
      new RegExp("(?:^|; )" + this.COOKIE_KEY + "=([^;]*)"),
    );
    return match ? decodeURIComponent(match[1]) : null;
  },

  clearCookie() {
    document.cookie = `${this.COOKIE_KEY}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/`;
  },

  // AJAX request for login
  async login(username, password, remember, loginType = "customer") {
    try {
      const res = await fetch("api/auth.php?action=login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          username: username.trim(),
          password,
          loginType,
        }),
      });
      const data = await res.json();
      if (data.success) {
        this.setSession(data.user);
        if (remember) this.setCookie(username);
        return { success: true, user: data.user };
      }
      return { success: false, error: data.error || "Login failed" };
    } catch (e) {
      return { success: false, error: "Network error" };
    }
  },

  // AJAX request for register
  async register(formData) {
    try {
      const res = await fetch("api/auth.php?action=register", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(formData),
      });
      const data = await res.json();
      if (data.success) {
        if (data.require_otp) {
          return { success: true, require_otp: true };
        }
        this.setSession(data.user);
        return { success: true, user: data.user };
      }
      return { success: false, error: data.error || "Registration failed" };
    } catch (e) {
      return { success: false, error: "Network error" };
    }
  },

  // check session for auto login
  async checkAutoLogin() {
    const stored = this.getCookie();
    if (stored) {
   
      try {
        const res = await fetch("api/auth.php?action=session");
        const data = await res.json();
        if (data.success && data.user) {
          this.setSession(data.user);
          return data.user;
        }
      } catch (e) {}
    }
    return null;
  },

  // AJAX request for forgot password
  async forgotPassword(username, loginType) {
    try {
      const res = await fetch("api/auth.php?action=forgot_password", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ username, loginType }),
      });
      return await res.json();
    } catch (e) {
      return { success: false, error: "Network error" };
    }
  },

  async resetPassword(otp, password) {
    try {
      const res = await fetch("api/auth.php?action=reset_password", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ otp, password }),
      });
      const data = await res.json();
      if (data.success) {
        this.setSession(data.user);
      }
      return data;
    } catch (e) {
      return { success: false, error: "Network error" };
    }
  },

  async logoutAPI() {
    try {
      await fetch("api/auth.php?action=logout");
    } catch (e) {}
  },
};
async function doLogin() {
  const btn = document.querySelector("#loginForm .btn-primary-custom");
  const originalText = btn.textContent;

  const username = document.getElementById("loginUser").value.trim();
  const password = document.getElementById("loginPass").value;
  const remember = document.getElementById("rememberMe").checked;
  const loginType =
    document.querySelector('input[name="loginType"]:checked')?.value ||
    "customer";

  if (!username || !password) {
    showToast("Please enter credentials", "error");
    return;
  }

  btn.innerHTML =
    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  btn.disabled = true;

  const result = await Auth.login(username, password, remember, loginType);

  btn.textContent = originalText;
  btn.disabled = false;

  if (result.success) {
    showToast(`Welcome back, ${result.user.name}! ☕`, "success");
    setTimeout(() => initApp(result.user), 500);
  } else {
    showToast(result.error, "error");
  }
}

async function doRegister() {
  const btn = document.querySelector("#registerForm .btn-primary-custom");
  const originalText = btn.textContent;

  const name = document.getElementById("regName").value.trim();
  const email = document.getElementById("regEmail").value.trim();
  const password = document.getElementById("regPass").value;
  const phone = document.getElementById("regPhone").value.trim();
  const regType =
    document.querySelector('input[name="regType"]:checked')?.value ||
    "customer";
  const role = document.getElementById("regRole")?.value || "admin";

  if (!name || !email || !password) {
    showToast("Please fill all fields", "error");
    return;
  }

  btn.innerHTML =
    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  btn.disabled = true;

  const result = await Auth.register({
    name,
    username: email,
    email: email,
    password,
    phone,
    regType,
    role,
  });

  btn.textContent = originalText;
  btn.disabled = false;

  if (result.success) {
    if (result.require_otp) {
      document.getElementById("registerForm").classList.remove("active");
      document.getElementById("otpForm").classList.add("active");
      showToast("OTP sent to your email!", "success");
      return;
    }
    showToast("Account created! ☕", "success");
    setTimeout(() => initApp(result.user), 500);
  } else {
    showToast(result.error, "error");
  }
}

// verify OTP
async function verifyOTP() {
  const btn = document.querySelector("#otpForm .btn-primary-custom");
  const originalText = btn.textContent;
  const otp = document.getElementById("otpCode").value.trim();

  if (otp.length !== 6) {
    showToast("Enter 6-digit OTP", "error");
    return;
  }

  btn.innerHTML =
    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  btn.disabled = true;

  try {
    const fd = new URLSearchParams();
    fd.append("action", "verify_otp");
    fd.append("otp", otp);

    const res = await fetch("api/auth.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: fd.toString(),
    });
    const result = await res.json();

    btn.textContent = originalText;
    btn.disabled = false;

    if (result.success) {
      document.getElementById("otpCode").value = "";
      showToast("Verified! Welcome!", "success");
      setTimeout(() => initApp(result.user), 500);
    } else {
      showToast(result.error, "error");
    }
  } catch (e) {
    btn.textContent = originalText;
    btn.disabled = false;
    showToast("Verification failed", "error");
  }
}

async function doLogout() {
  await Auth.logoutAPI();
  Auth.clearSession();
  location.reload();
}

function hideAllForms() {
  document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
}

function showRegister() {
  hideAllForms();
  document.getElementById("registerForm").classList.add("active");
}

function showLogin() {
  hideAllForms();
  document.getElementById("loginForm").classList.add("active");
  const loginType = document.querySelector('input[name="loginType"]:checked')?.value || 'customer';
  toggleAuthVisual(loginType);
}

function toggleRegRole() {
  const type = document.querySelector('input[name="regType"]:checked')?.value;
  const roleGroup = document.getElementById("regRoleGroup");
  if (type === "staff") {
    roleGroup.classList.remove("d-none");
  } else {
    roleGroup.classList.add("d-none");
  }
}

function toggleAuthVisual(type) {
  localStorage.setItem("lastLoginType", type);
  const pLink = document.getElementById("forgotPasswordLink");
  if (type === "staff") {
    document.getElementById("visualCustomer").classList.remove("active-visual");
    document.getElementById("visualStaff").classList.add("active-visual");
    if(pLink) pLink.style.display = 'none';
  } else {
    document.getElementById("visualStaff").classList.remove("active-visual");
    document.getElementById("visualCustomer").classList.add("active-visual");
    if(pLink) pLink.style.display = '';
  }
}

function showForgotPassword() {
  hideAllForms();
  document.getElementById("forgotPasswordForm").classList.add("active");
}

async function doForgotPassword() {
  const btn = document.querySelector("#forgotPasswordForm .btn-login-submit");
  const originalText = btn.textContent;
  const username = document.getElementById("forgotEmail").value.trim();
  const loginType = 'customer';

  if (!username) {
    showToast("Please enter an email or username", "error");
    return;
  }

  btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  btn.disabled = true;

  const result = await Auth.forgotPassword(username, loginType);

  btn.textContent = originalText;
  btn.disabled = false;

  if (result.success) {
    showToast("OTP sent. Check your email.", "success");
    hideAllForms();
    document.getElementById("resetPasswordForm").classList.add("active");
  } else {
    showToast(result.error, "error");
  }
}

async function doResetPassword() {
  const btn = document.querySelector("#resetPasswordForm .btn-login-submit");
  const originalText = btn.textContent;
  const otp = document.getElementById("resetOtp").value.trim();
  const password = document.getElementById("resetPass").value;

  if (!otp || !password) {
    showToast("Please enter OTP and new password", "error");
    return;
  }

  btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  btn.disabled = true;

  const result = await Auth.resetPassword(otp, password);

  btn.textContent = originalText;
  btn.disabled = false;

  if (result.success) {
    showToast("Password updated! Logging in...", "success");
    setTimeout(() => initApp(result.user), 500);
  } else {
    showToast(result.error, "error");
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const lastType = localStorage.getItem("lastLoginType");
  if (lastType === "staff") {
    const staffToggle = document.getElementById("typeStaff");
    if (staffToggle) {
      staffToggle.checked = true;
      toggleAuthVisual("staff");
    }
  }

  document.getElementById("loginPass")?.addEventListener("keydown", (e) => {
    if (e.key === "Enter") doLogin();
  });
  document.getElementById("regPass")?.addEventListener("keydown", (e) => {
    if (e.key === "Enter") doRegister();
  });

  // toggle password
  document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', function() {
      const input = this.previousElementSibling;
      if (input && input.type === 'password') {
        input.type = 'text';
        this.classList.remove('bi-eye-slash');
        this.classList.add('bi-eye');
      } else if (input) {
        input.type = 'password';
        this.classList.remove('bi-eye');
        this.classList.add('bi-eye-slash');
      }
    });
  });
});
