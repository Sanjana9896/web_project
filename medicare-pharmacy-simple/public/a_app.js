(() => {
  const byId = id => document.getElementById(id);
  const showPassword = document.querySelector('.show-password');
  showPassword?.addEventListener('click', () => {
    const input = byId('loginPassword');
    input.type = input.type === 'password' ? 'text' : 'password';
    showPassword.setAttribute('aria-label', input.type === 'password' ? 'Show password' : 'Hide password');
  });

   
  const loginForm = byId('loginForm');
  const loginErrors = loginForm?.querySelectorAll('[data-login-error]');
  function showLoginErrors(errors) {
    loginErrors.forEach(element => {
      element.textContent = errors[element.dataset.loginError] || '';
    });
  }
  loginForm?.addEventListener('submit', async event => {
    event.preventDefault();
    const submit = loginForm.querySelector('button[type="submit"]');
    if (submit.disabled) return;
    submit.disabled = true;
    loginForm.setAttribute('aria-busy', 'true');
    showLoginErrors({});
    try {
       
      const response = await fetch(loginForm.getAttribute('action'), {
        method: 'POST',
        body: new FormData(loginForm),
        headers: {Accept: 'application/json'},
      });
      const result = await response.json();
      if (response.ok && result.redirect) {
        location.assign(result.redirect);
        return;
      }
      showLoginErrors(result.errors || {form: 'Sign-in failed. Refresh the page and try again.'});
    } catch {
      showLoginErrors({form: 'Could not reach MediCare. Refresh the page and try again.'});
    } finally {
      submit.disabled = false;
      loginForm.removeAttribute('aria-busy');
    }
  });

   
  const searchForm = byId('customerSearchForm');
  const customerSearch = byId('customerSearch');
  let searchTimer;
  let pendingSearch;
  async function searchCustomers() {
    const request = new AbortController();
    pendingSearch?.abort();
    pendingSearch = request;
    const target = new URL(searchForm.getAttribute('action'), document.baseURI);
    target.search = new URLSearchParams(new FormData(searchForm)).toString();
    const error = byId('customerSearchError');
    error.textContent = '';
    try {
      const response = await fetch(target, {signal: request.signal});
      if (!response.ok) throw new Error('Search failed');
      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      if (request.signal.aborted) return;
      const table = page.getElementById('customerTable');
      const footer = page.getElementById('customerTableFoot');
      if (!table || !footer) {
        location.assign(target);
        return;
      }
      byId('customerTable').replaceWith(table);
      byId('customerTableFoot').replaceWith(footer);
      history.replaceState(history.state, '', target);
    } catch {
      if (!request.signal.aborted) error.textContent = 'Search could not load. Try again.';
    }
  }
  searchForm?.addEventListener('submit', event => {
    event.preventDefault();
    clearTimeout(searchTimer);
    searchCustomers();
  });
  customerSearch?.addEventListener('input', () => {
    clearTimeout(searchTimer);
    pendingSearch?.abort();
    searchTimer = setTimeout(searchCustomers, 300);
  });

   
  const profileButton = byId('profileButton');
  const profileMenu = byId('profileMenu');
  function showProfileMenu(show) {
    profileMenu.classList.toggle('hidden', !show);
    profileButton.setAttribute('aria-expanded', String(show));
  }
  profileButton?.setAttribute('aria-expanded', 'false');
  profileButton?.addEventListener('click', () => showProfileMenu(profileMenu.classList.contains('hidden')));

  byId('activityToggle')?.addEventListener('click', event => {
    const collapsed = document.querySelector('.extra-activity').classList.toggle('hidden');
    event.currentTarget.textContent = collapsed ? 'See all activity →' : 'Show less ↑';
  });

  document.querySelectorAll('[data-submit-on-change]').forEach(select => {
    select.addEventListener('change', () => select.form.requestSubmit());
  });
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

   
  const fileInput = byId('prescriptionFile');
  const uploadCard = document.querySelector('.upload-card');
  function showFileName() {
    byId('uploadFilename').textContent = fileInput.files[0]?.name || 'or drag and drop here';
    if (fileInput.files.length) fileInput.form.requestSubmit();
  }
  fileInput?.addEventListener('change', showFileName);
  uploadCard?.addEventListener('dragover', event => {
    event.preventDefault();
    uploadCard.classList.add('dragging');
  });
  uploadCard?.addEventListener('dragleave', event => {
    if (!uploadCard.contains(event.relatedTarget)) uploadCard.classList.remove('dragging');
  });
  uploadCard?.addEventListener('drop', event => {
    event.preventDefault();
    uploadCard.classList.remove('dragging');
    if (event.dataTransfer.files.length) {
      const selected = new DataTransfer();
      selected.items.add(event.dataTransfer.files[0]);
      fileInput.files = selected.files;
      showFileName();
    }
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && profileMenu) showProfileMenu(false);
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k' && byId('workspace')) {
      event.preventDefault();
      const search = byId('customerSearch');
      if (search) search.focus();
      else location.href = 'a_app.php?page=customers#customerSearch';
    }
  });

  const toast = byId('toast');
  if (toast.classList.contains('show')) setTimeout(() => toast.classList.remove('show'), 5000);
})();

 
(() => {
  const form = document.getElementById('deliveryConfirm');
  if (!form) return;
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const button = form.querySelector('button[type="submit"]');
    const error = document.getElementById('deliveryOtpError');
    if (button.disabled) return;
    button.disabled = true;
    error.textContent = '';
    try {
      const response = await fetch(form.getAttribute('action'), {
        method: 'POST', body: new FormData(form), headers: {Accept: 'application/json'}
      });
      const result = await response.json();
      if (response.ok && result.redirect) {
        location.assign(result.redirect);
        return;
      }
      error.textContent = result.errors?.otp || 'Refresh the page and try again.';
    } catch {
      error.textContent = 'Could not confirm delivery. Try again.';
    } finally {
      button.disabled = false;
    }
  });
})();
