document.addEventListener('click', event => {
  const trigger = event.target.closest('[data-zoom]');
  const dialog = document.querySelector('#image-viewer');
  if (trigger && dialog) {
    dialog.querySelector('img').src = trigger.dataset.zoom;
    dialog.querySelector('img').alt = trigger.dataset.alt || 'Product image';
    dialog.querySelector('p').textContent = trigger.dataset.alt || '';
    dialog.showModal();
  }
  if (event.target.closest('.close-image')) dialog.close();
  if (event.target === dialog) dialog.close();
});
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-password-toggle]').forEach(toggle => {
    toggle.addEventListener('click', () => {
      const input = toggle.parentElement.querySelector('input');
      const showing = input.type === 'password';
      input.type = showing ? 'text' : 'password';
      const label = input.name === 'confirm' ? 'confirm password' : 'password';
      toggle.setAttribute('aria-label', (showing ? 'Hide ' : 'Show ') + label);
      toggle.setAttribute('aria-pressed', String(showing));
    });
  });
  document.querySelectorAll('[data-product-form] input[type=file]').forEach(input => {
    input.addEventListener('change', () => {
      const file=input.files[0];
      input.setCustomValidity(file && (file.size>2097152 || !['image/jpeg','image/png','image/webp'].includes(file.type))?'Choose a JPG, PNG or WebP image no larger than 2 MB.':'');
    });
  });
  const form=document.querySelector('[data-account-form]');
  const name=form?.querySelector('[name=name]');
  if (name) { const validateName=()=>name.setCustomValidity(/^[\p{L} '.@/\-]{3,100}$/u.test(name.value)?'':'Use 3–100 letters or spaces and apostrophe, hyphen, period, @ or /.'); name.addEventListener('input',validateName); }
  const password=form?.querySelector('[name=password]');
  const confirm=form?.querySelector('[name=confirm]');
  if (!password || !confirm) return;
  const validate=()=>confirm.setCustomValidity(confirm.value && confirm.value!==password.value?'Passwords must match.':'');
  password.addEventListener('input',validate);confirm.addEventListener('input',validate);
});
