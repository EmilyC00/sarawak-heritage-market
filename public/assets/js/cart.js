document.addEventListener('click', event => {
    const button = event.target.closest('[data-cart-step]');
    if (!button || button.disabled) return;

    const input = document.getElementById(button.dataset.quantityTarget);
    if (!input) return;

    const step = Number(button.dataset.cartStep);
    const current = Number(input.value);
    const minimum = Number(input.min || 1);
    const maximum = Number(input.max || Number.MAX_SAFE_INTEGER);
    const next = Math.min(maximum, Math.max(minimum, current + step));
    if (next === current) return;

    input.value = String(next);
    const form = input.form;
    if (form) form.requestSubmit();
});
