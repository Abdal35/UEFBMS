const password = document.querySelector('#password');
document.querySelector('#practice')?.addEventListener('change', e => {
    document.querySelector('#email').value = e.target.value;
    password.value = e.target.value ? 'Demo@1234' : '';
});
document.querySelector('#show-password')?.addEventListener('change', e => {
    password.type = e.target.checked ? 'text' : 'password';
});
document.querySelector('.cancel')?.addEventListener('submit', e => {
    if (!confirm('Cancel this request and release the slot?')) e.preventDefault();
});
const start = document.querySelector('#start_time');
const end = document.querySelector('#end_time');
function checkTimes() {
    end.setCustomValidity(start.value && end.value && start.value >= end.value ? 'End time must follow start time.' : '');
}
if (start && end) {
    for (const el of [start, end]) el.addEventListener('input', checkTimes);
    checkTimes();
}
for (const input of document.querySelectorAll('input[required][type=text], textarea[required]')) {
    input.addEventListener('input', () => input.setCustomValidity(input.value.trim() ? '' : 'Enter a value.'));
}
