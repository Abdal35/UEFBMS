const password = document.querySelector('#password');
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

const drawer = document.querySelector('#drawer');
if (drawer) {
    const toggle = document.querySelector('.menu');
    const side = document.querySelector('.sidebar');
    const compact = matchMedia('(max-width: 930px)');
    function positionMenu() {
        drawer.close();
        if (compact.matches) drawer.append(side);
        else drawer.after(side);
    }
    positionMenu();
    compact.addEventListener('change', positionMenu);
    toggle.addEventListener('click', () => {
        drawer.showModal();
        toggle.setAttribute('aria-expanded', 'true');
    });
    drawer.addEventListener('close', () => toggle.setAttribute('aria-expanded', 'false'));
    drawer.addEventListener('click', e => {
        if (e.target === drawer || e.target.closest('.close-menu, a')) drawer.close();
    });
    window.addEventListener('pageshow', () => drawer.close());
}
document.querySelector('#print-report')?.addEventListener('click', () => window.print());
const clock = document.querySelector('#pkt');
if (clock) {
    const localTime = new Intl.DateTimeFormat('en-US', {
        timeZone: 'Asia/Karachi', hour: 'numeric', minute: '2-digit'
    });
    const refresh = () => clock.textContent = localTime.format(new Date()) + ' PKT';
    refresh();
    setInterval(refresh, 15000);
}
document.querySelector('#show-password')?.addEventListener('change', e => {
    e.target.parentElement.title = e.target.checked ? 'Hide password' : 'Show password';
});
