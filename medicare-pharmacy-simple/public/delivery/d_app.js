(() => {
   
  const form = document.getElementById('otpForm');
  if (!form) return;
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const button = form.querySelector('button');
    const error = document.getElementById('otpError');
    button.disabled = true;
    error.textContent = '';
    try {
      const response = await fetch('d_rider.php', {
        method: 'POST', body: new FormData(form), headers: {Accept: 'application/json'}
      });
      const result = await response.json();
      if (response.ok && result.success) location.assign(result.redirect);
      else error.textContent = result.message || 'Try again.';
    } catch {
      error.textContent = 'Could not confirm delivery. Try again.';
    } finally {
      button.disabled = false;
    }
  });
})();
