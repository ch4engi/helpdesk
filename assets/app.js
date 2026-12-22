// Forms work through PHP. JavaScript adds the password toggle and instant queue filters.
const reveal = document.querySelector('#reveal');
if (reveal) {
    reveal.addEventListener('click', () => {
        const password = document.querySelector('#password');
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        reveal.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
}

const search = document.querySelector('#search');
if (search) {
    const tabs = document.querySelectorAll('.tabs button');
    const items = document.querySelectorAll('.item');
    const category = document.querySelector('#category');
    const priority = document.querySelector('#priority');
    let status = 'All tickets';

    function filterTickets() {
        const keyword = search.value.trim().toLowerCase();
        let count = 0;
        for (const tab of tabs) {
            tab.setAttribute('aria-pressed', tab.dataset.status === status);
        }
        for (const item of items) {
            const match = (status === 'All tickets' || status === item.dataset.status)
                && (!category.value || category.value === item.dataset.category)
                && (!priority.value || priority.value === item.dataset.priority)
                && item.textContent.toLowerCase().includes(keyword);
            item.hidden = !match;
            if (match) count++;
        }
        if (items.length) {
            document.querySelector('#shown').textContent = count;
            document.querySelector('#no-results').hidden = count > 0;
        }
    }

    for (const tab of tabs) {
        tab.addEventListener('click', () => {
            status = tab.dataset.status;
            filterTickets();
        });
    }
    search.addEventListener('input', filterTickets);
    category.addEventListener('change', filterTickets);
    priority.addEventListener('change', filterTickets);
    document.querySelector('#reset')?.addEventListener('click', () => {
        status = 'All tickets';
        search.value = category.value = priority.value = '';
        filterTickets();
        search.focus();
    });
    window.addEventListener('pageshow', filterTickets);
}

// Dark mode toggle
const themeToggle = document.getElementById('theme-toggle');
const root = document.documentElement;
const savedTheme = localStorage.getItem('relay-theme') || 'light';
applyTheme(savedTheme);

function applyTheme(theme) {
    root.dataset.theme = theme;

    if (themeToggle) {
        themeToggle.setAttribute('aria-pressed', theme === 'dark');
    }
}

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const isDark = root.dataset.theme === 'dark';

        applyTheme(isDark ? 'light' : 'dark');
        localStorage.setItem('relay-theme', root.dataset.theme);
    });
}