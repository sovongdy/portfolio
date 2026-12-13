const menu = document.querySelector('#menu');
const links = document.querySelector('#links');
const tabs = [...links.querySelectorAll('a')];
const sections = tabs.map(tab => document.querySelector(tab.hash));

function setMenu(open) {
    menu.setAttribute('aria-expanded', String(open));
    links.classList.toggle('open', open);
}

menu.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') !== 'true'));
document.addEventListener('click', event => {
    if (!menu.contains(event.target)) setMenu(false);
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && links.classList.contains('open')) {
        setMenu(false);
        menu.focus();
    }
});

const postId = new URLSearchParams(location.search).get('post');
if (postId) {
    for (const link of document.querySelectorAll('nav a')) link.href = location.pathname + link.hash;
    links.querySelector('[href$="#blog"]').setAttribute('aria-current', 'page');
}

function highlightSection() {
    if (postId) return;
    const atEnd = window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 2;
    const visible = sections.filter(section => !section.hidden);
    const selected = visible.find(section => '#' + section.id === location.hash);
    let active = visible.filter(section => section.getBoundingClientRect().top <= 140).pop() || visible[0];
    if (atEnd && window.scrollY > 0) {
        // Several short sections can share the same final scroll position.
        active = selected && selected.getBoundingClientRect().top >= 90 ? selected : visible.at(-1);
    }
    tabs.forEach((tab, index) => {
        if (sections[index] === active) tab.setAttribute('aria-current', 'location');
        else tab.removeAttribute('aria-current');
    });
}

for (const event of ['load', 'scroll', 'resize', 'hashchange']) {
    window.addEventListener(event, highlightSection);
}
highlightSection();
