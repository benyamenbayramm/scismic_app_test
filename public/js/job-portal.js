const API = '/api/v1';
let token = localStorage.getItem('job_portal_token') || '';
let editMode = false;

const authMessage = document.getElementById('authMessage');
const postingContainer = document.getElementById('posting');
const tokenStatus = document.getElementById('tokenStatus');
const logoutBtn = document.getElementById('logoutBtn');

// Quick Login - Creates demo user and auto-login
async function quickLogin() {
  try {
    tokenStatus.textContent = 'Status: Creating demo user...';

    const response = await fetch(`${API}/quick-login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
    });

    const result = await response.json();

    if (response.ok && result.token) {
      token = result.token;
      localStorage.setItem('job_portal_token', token);

      tokenStatus.textContent = `Status: Logged in as ${result.user.name} ✓`;
      tokenStatus.classList.add('text-success');
      authMessage.classList.add('hidden');
      logoutBtn.classList.remove('hidden');

      await loadPosting();
    } else {
      tokenStatus.textContent = 'Status: Login failed ✗';
      tokenStatus.classList.remove('text-success');
      alert('Quick login failed: ' + (result.message || 'Unknown error'));
    }
  } catch (error) {
    tokenStatus.textContent = 'Status: Login error ✗';
    tokenStatus.classList.remove('text-success');
    console.error('Quick login error:', error);
    alert('An error occurred during quick login');
  }
}

// Logout
async function logout() {
  if (!token) return;

  try {
    await fetch(`${API}/logout`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
    });
  } catch (error) {
    console.error('Logout error:', error);
  }

  localStorage.removeItem('job_portal_token');
  token = '';
  postingContainer.innerHTML = '';
  logoutBtn.classList.add('hidden');
  authMessage.classList.remove('hidden');
  tokenStatus.textContent = 'Status: Logged out ✗';
  tokenStatus.classList.remove('text-success');
}

// API Helper
async function api(path, opts = {}) {
  const headers = { 'Content-Type': 'application/json' };
  if (token) headers['Authorization'] = `Bearer ${token}`;

  const res = await fetch(`${API}${path}`, { headers, ...opts });

  if (res.status === 401) {
    handleInvalidToken();
    return { data: [] };
  }

  return res.json();
}

function handleInvalidToken() {
  localStorage.removeItem('job_portal_token');
  token = '';
  logoutBtn.classList.add('hidden');
  authMessage.classList.remove('hidden');
  postingContainer.innerHTML = '';
  tokenStatus.textContent = 'Status: Invalid token ✗';
  tokenStatus.classList.remove('text-success');
}

// Load Jobs
async function loadPosting() {
  if (!token) {
    handleInvalidToken();
    return;
  }

  const data = await api('/posting');
  if (!data.data) return;

  authMessage.classList.add('hidden');
  postingContainer.innerHTML = '';
  logoutBtn.classList.remove('hidden');

  (data.data || []).forEach(j => {
    const div = document.createElement('div');
    div.className = 'card bg-base-100 shadow-md';
    div.innerHTML = `
      <div class="card-body">
        <h2 class="card-title text-primary">${j.title}</h2>
        <p><strong>Company:</strong> ${j.company}</p>
        <p><strong>Type:</strong> ${j.type}</p>
        <p><strong>Location:</strong> ${j.location || 'N/A'}</p>
        <p><strong>Salary:</strong> ${j.salary?.min ?? 'N/A'} - ${j.salary?.max ?? 'N/A'}</p>
        <p><strong>Status:</strong> ${j.is_active ? '<span class="text-green-600">Active</span>' : '<span class="text-red-500">Inactive</span>'}</p>
        <p class="text-sm text-gray-500">Created: ${new Date(j.created_at).toLocaleString()}</p>
        <div class="card-actions justify-end mt-4">
          <button class="btn btn-sm btn-outline btn-primary" onclick="openModal(${j.id})">Edit</button>
          <button class="btn btn-sm btn-outline btn-error" onclick="deleteJob(${j.id})">Delete</button>
        </div>
      </div>
    `;
    postingContainer.appendChild(div);
  });
}

// Modal Management
function openModal(id = null) {
  const modal = document.getElementById('jobModal');
  modal.showModal();
  const form = document.getElementById('jobForm');
  form.reset();

  if (!token) {
    handleInvalidToken();
    modal.close();
    return;
  }

  if (id) {
    editMode = true;
    document.getElementById('modalTitle').textContent = 'Edit Job';
    loadJobIntoForm(id);
  } else {
    editMode = false;
    document.getElementById('modalTitle').textContent = 'Create Job';
  }
}

function closeModal() {
  document.getElementById('jobModal').close();
}

async function loadJobIntoForm(id) {
  const data = await api(`/posting/${id}`);
  const job = data.data || data;
  const form = document.getElementById('jobForm');
  form.id.value = job.id;
  form.title.value = job.title;
  form.company.value = job.company;
  form.location.value = job.location ?? '';
  form.type.value = job.type;
  form.salary_min.value = job.salary?.min ?? '';
  form.salary_max.value = job.salary?.max ?? '';
  form.description.value = job.description ?? '';
  form.is_active.checked = !!job.is_active;
}

// Form Submission
document.getElementById('jobForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const body = {};
  fd.forEach((v, k) => body[k] = v);
  body.is_active = !!fd.get('is_active');

  if (editMode && fd.get('id')) {
    await api(`/posting/${fd.get('id')}`, { method: 'PUT', body: JSON.stringify(body) });
  } else {
    await api('/posting', { method: 'POST', body: JSON.stringify(body) });
  }

  closeModal();
  await loadPosting();
});

// Delete Job
async function deleteJob(id) {
  if (!confirm('Are you sure you want to delete this job?')) return;
  await api(`/posting/${id}`, { method: 'DELETE' });
  await loadPosting();
}

// Initialize on load
if (token) {
  tokenStatus.textContent = 'Status: Token found ✓';
  tokenStatus.classList.add('text-success');
  authMessage.classList.add('hidden');
  logoutBtn.classList.remove('hidden');
  loadPosting();
} else {
  tokenStatus.textContent = 'Status: Not authenticated';
}
