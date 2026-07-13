// Users Module

async function loadUsers() {
  const users = await DB.getUsers();
  renderUsersGrid(users);
}

function renderUsersGrid(users) {
  const grid = document.getElementById('usersGrid');

  if (!users.length) {
    grid.innerHTML = '<div class="empty-state"><i class="bi bi-person-gear"></i><p>No staff found</p></div>';
    return;
  }

  grid.innerHTML = users.map(u => `
    <div class="user-card">
      <div class="user-card-actions">
        <button class="btn-edit" onclick="editUser(${u.id})" title="Edit"><i class="bi bi-pencil"></i></button>
        ${parseInt(u.id) !== parseInt(currentUser?.id) ? `<button class="btn-delete" onclick="deleteUserConfirm(${u.id})" title="Delete"><i class="bi bi-trash"></i></button>` : ''}
      </div>
      <div class="user-card-avatar">
        ${u.image ? `<img src="${u.image}" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">` : u.name.charAt(0).toUpperCase()}
      </div>
      <div class="user-card-name">${u.name}</div>
      <div class="user-card-username">@${u.username}</div>
      <div class="role-badge role-${u.role}">${u.role}</div>
      ${u.phone ? `<div style="font-size:12px;color:#aaa;margin-top:8px">${u.phone}</div>` : ''}
      <div style="font-size:11px;color:#ccc;margin-top:6px">Since ${new Date(u.created_at).toLocaleDateString('en-IN', {month:'short',year:'numeric'})}</div>
    </div>
  `).join('');
}

async function showUserModal(id = null) {
  document.getElementById('userModalTitle').textContent = id ? 'Edit Staff' : 'Add Staff Member';
  document.getElementById('staffId').value = id || '';

  if (id) {
    const u = await DB.getUserById(id);
    document.getElementById('sName').value = u.name;
    document.getElementById('sUsername').value = u.username;
    document.getElementById('sPassword').value = u.password || '';
    document.getElementById('sRole').value = u.role;
    document.getElementById('sPhone').value = u.phone || '';
  } else {
    ['sName','sUsername','sPassword','sPhone','sImage'].forEach(fid => {
      if (document.getElementById(fid)) document.getElementById(fid).value = '';
    });
    document.getElementById('sRole').value = 'admin';
    document.getElementById('sImagePreview').innerHTML = '<i class="bi bi-person"></i>';
  }

  if (id) {
     if (document.getElementById('sImage')) document.getElementById('sImage').value = '';
     const u = await DB.getUserById(id);
     if (u && u.image) {
       document.getElementById('sImagePreview').innerHTML = `<img src="${u.image}" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">`;
     } else {
       document.getElementById('sImagePreview').innerHTML = `<i class="bi bi-person"></i>`;
     }
  }

  new bootstrap.Modal(document.getElementById('userModal')).show();
}

function editUser(id) { showUserModal(id); }

async function saveUser() {
  const name = document.getElementById('sName').value.trim();
  const username = document.getElementById('sUsername').value.trim();
  const password = document.getElementById('sPassword').value;
  const id = parseInt(document.getElementById('staffId').value) || null;

  if (!name || !username) { showToast('Name and username required', 'error'); return; }
  if (!id && !password) { showToast('Password required for new staff', 'error'); return; }

  const data = {
    name, username,
    role: document.getElementById('sRole').value,
    phone: document.getElementById('sPhone').value.trim()
  };
  if (password) data.password = password;

  const imageFile = document.getElementById('sImage')?.files[0];
  if (imageFile) {
    data.image = await new Promise((resolve) => {
      const reader = new FileReader();
      reader.onload = (e) => resolve(e.target.result);
      reader.readAsDataURL(imageFile);
    });
  }

  if (id) {
    await DB.updateUser(id, data);
    showToast('Staff member updated', 'success');
    if (parseInt(id) === parseInt(currentUser?.id)) {
       const u = await DB.getUserById(id);
       Auth.setSession(u);
       initApp(u);
    }
  } else {
    const existing = await DB.getUserByUsername(username);
    if (existing) { showToast('Username already taken', 'error'); return; }
    await DB.createUser(data);
    showToast('Staff member added', 'success');
  }

  bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
  loadUsers();
}

async function deleteUserConfirm(id) {
  const u = await DB.getUserById(id);
  if (parseInt(u.id) === parseInt(currentUser?.id)) { showToast("Can't delete your own account", 'error'); return; }
  confirm2(`Remove staff member "${u.name}"?`, async () => {
    await DB.deleteUser(id);
    showToast('Staff member removed', 'success');
    loadUsers();
  });
}

function updateStaffImagePreview(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('sImagePreview').innerHTML = '<img src="' + e.target.result + '" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

