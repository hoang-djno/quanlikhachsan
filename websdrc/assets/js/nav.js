document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('nav-user-area');
  if (!container) return;

  function getUserFromStorage() {
    try {
      const userJson = localStorage.getItem('user');
      if (userJson) return JSON.parse(userJson);
    } catch (_) {}

    try {
      const fallbackJson = localStorage.getItem('userData');
      if (fallbackJson) {
        const data = JSON.parse(fallbackJson);
        return {
          full_name: data.name || data.full_name || 'User',
          email: data.email,
          phone: data.phone,
          role: 'customer',
        };
      }
    } catch (_) {}
    return null;
  }

  function renderLoggedOut() {
    container.innerHTML = `
      <a href="login.html" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">Login</a>
    `;
  }

  function openProfilePanel(user) {
    // Remove existing panel if any
    const old = document.getElementById('profile-slide-panel');
    if (old) old.remove();

    const displayName = user.full_name || user.username || 'User';
    const email = user.email || '';
    const phone = user.phone || 'Not provided';
    const address = user.address || 'Not provided';
    const role = (user.role || 'customer').toLowerCase();
    const isAdmin = role === 'admin';

    const panel = document.createElement('div');
    panel.id = 'profile-slide-panel';
    panel.innerHTML = `
      <div class="fixed inset-0 z-[100]">
        <div id="profile-backdrop" class="absolute inset-0 bg-black/40 opacity-0 transition-opacity"></div>
        <aside class="absolute right-0 top-0 h-full w-full sm:w-[460px] bg-white shadow-2xl transform translate-x-full transition-transform">
          <div class="flex items-center justify-between border-b px-5 py-4">
            <div>
              <p class="text-xs uppercase tracking-wide text-gray-500">Account</p>
              <h3 class="text-lg font-semibold text-gray-900">Profile</h3>
            </div>
            <button id="profile-close" class="p-2 rounded hover:bg-gray-100"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5"><path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 11-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/></svg></button>
          </div>

          <div class="px-6 py-6 space-y-6 overflow-y-auto h-[calc(100%-56px)]">
            <!-- Profile Header -->
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-full bg-blue-600 text-white flex items-center justify-center text-2xl font-semibold">${(displayName[0]||'U').toUpperCase()}</div>
              <div>
                <p class="text-lg font-semibold text-gray-900">${displayName}</p>
                <p class="text-sm text-gray-500">${email}</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs ${isAdmin? 'bg-purple-100 text-purple-700':'bg-green-100 text-green-700'}">${isAdmin? 'Admin':'Customer'}</span>
              </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 gap-4">
              <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500">Total Bookings</p>
                <p class="text-xl font-bold text-gray-900">0</p>
              </div>
              <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500">Reward Points</p>
                <p class="text-xl font-bold text-gray-900">0</p>
              </div>
            </div>

            <!-- Personal Information -->
            <div class="space-y-4">
              <h4 class="text-sm font-semibold text-gray-900">Personal Information</h4>
              <div class="space-y-3">
                <div class="flex items-center gap-3">
                  <i class="fas fa-user text-gray-400 w-4"></i>
                  <div>
                    <p class="text-xs text-gray-500">Full Name</p>
                    <p class="text-sm font-medium text-gray-900">${displayName}</p>
                  </div>
                </div>
                <div class="flex items-center gap-3">
                  <i class="fas fa-envelope text-gray-400 w-4"></i>
                  <div>
                    <p class="text-xs text-gray-500">Email</p>
                    <p class="text-sm font-medium text-gray-900">${email}</p>
                  </div>
                </div>
                <div class="flex items-center gap-3">
                  <i class="fas fa-phone text-gray-400 w-4"></i>
                  <div>
                    <p class="text-xs text-gray-500">Phone</p>
                    <p class="text-sm font-medium text-gray-900">${phone}</p>
                  </div>
                </div>
                <div class="flex items-center gap-3">
                  <i class="fas fa-map-marker-alt text-gray-400 w-4"></i>
                  <div>
                    <p class="text-xs text-gray-500">Address</p>
                    <p class="text-sm font-medium text-gray-900">${address}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3 pt-4 border-t">
              <button id="edit-profile-btn" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                <i class="fas fa-edit"></i>
                Edit Profile
              </button>
              <a href="${isAdmin ? 'admin/profile.html' : 'profile-user.html'}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                <i class="fas fa-external-link-alt"></i>
                View Full Profile
              </a>
              ${isAdmin ? '<a href="admin/admin.html" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50"><i class="fas fa-tachometer-alt"></i>Admin Dashboard</a>' : ''}
            </div>
          </div>
        </aside>
      </div>
    `;

    document.body.appendChild(panel);

    const sidebar = panel.querySelector('aside');
    const backdrop = panel.querySelector('#profile-backdrop');
    const closeBtn = panel.querySelector('#profile-close');
    const close = () => {
      sidebar.classList.add('translate-x-full');
      backdrop.classList.add('opacity-0');
      setTimeout(() => panel.remove(), 200);
    };

    requestAnimationFrame(() => {
      sidebar.classList.remove('translate-x-full');
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      backdrop.style.transitionProperty = 'opacity';
    });

    closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); }, { once: true });

    // Add edit profile functionality
    const editProfileBtn = panel.querySelector('#edit-profile-btn');
    if (editProfileBtn) {
      editProfileBtn.addEventListener('click', () => {
        openEditProfileForm(user, panel);
      });
    }
  }

  function openEditProfileForm(user, panel) {
    const displayName = user.full_name || user.username || 'User';
    const email = user.email || '';
    const phone = user.phone || '';
    const address = user.address || '';

    const editForm = document.createElement('div');
    editForm.id = 'edit-profile-form';
    editForm.innerHTML = `
      <div class="fixed inset-0 z-[200]">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
          <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
            <div class="flex items-center justify-between border-b px-6 py-4">
              <h3 class="text-lg font-semibold text-gray-900">Edit Profile</h3>
              <button id="close-edit-form" class="p-2 rounded hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                  <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 11-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
                </svg>
              </button>
            </div>
            
            <form id="profile-edit-form" class="px-6 py-4 space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="edit-full-name" value="${displayName}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="edit-email" value="${email}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="tel" id="edit-phone" value="${phone}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea id="edit-address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">${address}</textarea>
              </div>
              
              <div class="flex gap-3 pt-4">
                <button type="button" id="cancel-edit" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" id="save-profile" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    `;

    document.body.appendChild(editForm);

    const closeEditForm = () => {
      editForm.remove();
    };

    const closeBtn = editForm.querySelector('#close-edit-form');
    const cancelBtn = editForm.querySelector('#cancel-edit');
    const backdrop = editForm.querySelector('.bg-black\\/50');
    const form = editForm.querySelector('#profile-edit-form');

    closeBtn.addEventListener('click', closeEditForm);
    cancelBtn.addEventListener('click', closeEditForm);
    backdrop.addEventListener('click', closeEditForm);

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const updatedData = {
        id: user.id,
        full_name: editForm.querySelector('#edit-full-name').value,
        email: editForm.querySelector('#edit-email').value,
        phone: editForm.querySelector('#edit-phone').value,
        address: editForm.querySelector('#edit-address').value
      };

      try {
        // Call API to update profile
        const response = await fetch('../backend/api/user/update-profile.php', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(updatedData)
        });

        const result = await response.json();
        
        if (response.ok) {
          // Update localStorage with new data
          const currentUser = getUserFromStorage();
          const updatedUser = { ...currentUser, ...updatedData };
          
          localStorage.setItem('user', JSON.stringify(updatedUser));
          localStorage.setItem('userData', JSON.stringify(updatedUser));
          
          // Show success message
          alert('Profile updated successfully!');
          
          // Close edit form and refresh profile panel
          closeEditForm();
          panel.remove();
          openProfilePanel(updatedUser);
          
        } else {
          alert('Failed to update profile: ' + result.message);
        }
        
      } catch (error) {
        alert('Network error. Please try again.');
        console.error('Update profile error:', error);
      }
    });
  }

  function renderLoggedIn(user) {
    const displayName = user.full_name || user.username || 'User';
    const initial = (displayName[0] || 'U').toUpperCase();
    const isAdmin = (user.role || '').toLowerCase() === 'admin';

    const profileHref = isAdmin ? 'admin/profile.html' : 'profile-user.html';
    const dashboardHref = 'admin/admin.html';

    container.innerHTML = `
      <div class="relative" id="avatar-wrapper">
        <button id="avatar-btn" class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold focus:outline-none">
          ${initial}
        </button>
        <div id="avatar-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
          <div class="px-4 py-3 border-b">
            <p class="text-sm font-medium text-gray-900 truncate">${displayName}</p>
            <p class="text-xs text-gray-500 truncate">${user.email || ''}</p>
          </div>
          <a href="${profileHref}" id="open-profile-panel" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
          ${isAdmin ? `<a href="${dashboardHref}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Admin Dashboard</a>` : ''}
          <button id="logout-btn" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</button>
        </div>
      </div>
    `;

    const btn = container.querySelector('#avatar-btn');
    const menu = container.querySelector('#avatar-menu');
    const logoutBtn = container.querySelector('#logout-btn');
    const profileBtn = container.querySelector('#open-profile-panel');

    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
      const wrapper = document.getElementById('avatar-wrapper');
      if (!wrapper) return;
      if (!wrapper.contains(e.target)) {
        menu.classList.add('hidden');
      }
    });

    logoutBtn.addEventListener('click', () => {
      localStorage.removeItem('user');
      localStorage.removeItem('token');
      localStorage.removeItem('isLoggedIn');
      localStorage.removeItem('userData');
      window.location.href = 'index.html';
    });

    profileBtn.addEventListener('click', (e) => {
      e.preventDefault();
      openProfilePanel(user);
    });
  }

  const user = getUserFromStorage();
  if (user) {
    renderLoggedIn(user);
  } else {
    renderLoggedOut();
  }
});


