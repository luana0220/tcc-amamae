document.addEventListener('click', function (event) {
    const link = event.target.closest('a[data-logout-url]');
    if (!link) return;
    event.preventDefault();
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = link.dataset.logoutUrl;
    const input = document.createElement('input');
    input.type = 'hidden'; input.name = 'csrf'; input.value = token;
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
});
