const password = document.querySelector('#password');
document.querySelector('#practice')?.addEventListener('change', e => {
    document.querySelector('#email').value = e.target.value;
    password.value = e.target.value ? 'Demo@1234' : '';
});
document.querySelector('#show-password')?.addEventListener('change', e => {
    password.type = e.target.checked ? 'text' : 'password';
});
