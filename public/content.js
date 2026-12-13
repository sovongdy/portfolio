const collections = {
    experience: { title: 'role', subtitle: 'company', label: 'Work Experience' },
    education: { title: 'degree', subtitle: 'school', label: 'Education' },
    certificates: { title: 'title', section: 'certificates' },
    achievements: { title: 'title', section: 'achievement' },
    blog: { title: 'title', section: 'blog' },
};

function element(tag, text) {
    const node = document.createElement(tag);
    node.textContent = text;
    return node;
}

const socialHomepages = {
    facebook: 'https://www.facebook.com/',
    instagram: 'https://www.instagram.com/',
    youtube: 'https://www.youtube.com/',
    telegram: 'https://telegram.org/',
    whatsapp: 'https://www.whatsapp.com/',
    github: 'https://github.com/',
};

function renderFooter(links = {}) {
    const footer = document.querySelector('#social');
    for (const icon of footer.querySelectorAll('[data-social]')) {
        const platform = icon.dataset.social;
        const value = links?.[platform];
        icon.hidden = typeof value !== 'string';
        if (icon.hidden) continue;

        const url = value.trim();
        const custom = /^https?:\/\//i.test(url) && safeUrl(url);
        icon.href = custom || socialHomepages[platform];
        icon.title = icon.getAttribute('aria-label') + (custom ? '' : ' homepage');
    }
    footer.hidden = !footer.querySelector('a:not([hidden])');
}

function renderProfile(profile) {
    renderFooter(profile.socialLinks);
    if (postId) return;
    if (!profile?.name) throw new Error('Missing profile name');
    document.title = [profile.name, profile.headline].filter(Boolean).join(' | ');
    document.querySelector('meta[name="description"]').content =
        [profile.headline, profile.location].filter(Boolean).join(' · ');
    document.querySelector('.brand img').alt = profile.name;
    for (const node of document.querySelectorAll('[data-profile]')) {
        const value = profile[node.dataset.profile];
        node.textContent = value || '';
        (node.matches('dd') ? node.parentElement : node).hidden = !value;
    }
    document.querySelector('.info').hidden = !document.querySelector('dl > div:not([hidden])');
    const photo = document.querySelector('.photo img');
    if (profile.photo && profile.photo !== 'images/profile-placeholder.svg') {
        const frame = photo.closest('figure');
        frame.hidden = false;
        photo.onerror = () => {
            frame.hidden = true;
            highlightSection();
        };
        photo.alt = profile.name;
        photo.src = profile.photo;
    }
}

function timelineBadge(key) {
    const badge = element('div', '');
    badge.className = 'timeline-badge';
    const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    icon.setAttribute('viewBox', '0 0 24 24');
    icon.setAttribute('aria-hidden', 'true');
    const path = document.createElementNS(icon.namespaceURI, 'path');
    path.setAttribute('d', key === 'education'
        ? 'M1 9l11-5 11 5-11 5zM5 13l7 3 7-3v5l-7 3-7-3z'
        : 'M8 5V3h8v2h4a2 2 0 0 1 2 2v4H2V7a2 2 0 0 1 2-2zm-6 8h8v2h4v-2h8v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z');
    icon.append(path);
    badge.append(icon, element('span', collections[key].label));
    return badge;
}

function timelineCard(key, item) {
    const { title, subtitle } = collections[key];
    const card = element('article', '');
    card.append(timelineBadge(key), element('h3', item[title]));
    const organization = [item[subtitle], item.location].filter(Boolean).join(' | ');
    if (organization) card.append(element('p', organization));
    const dates = item.date || [item.startYear, item.endYear].filter(Boolean).join(' – ');
    if (dates) {
        const period = element('p', dates);
        period.className = 'period';
        card.append(period);
    }
    if (item.description) card.append(element('p', item.description));
    addLink(card, item.url, item.linkText);
    return card;
}

async function loadContent(key) {
    const path = 'data/' + key + '.json';
    const target = document.querySelector('#' + key + '-cards');
    try {
        const response = await fetch(path, { cache: 'no-cache' });
        if (!response.ok) throw new Error(response.statusText);
        const data = await response.json();
        if (key === 'profile') return renderProfile(data);
        if (!Array.isArray(data)) throw new Error('Expected a list');
        const { title, label, section } = collections[key];
        if (data.some(item => !item?.[title])) throw new Error('Missing ' + title);
        const link = tabs.find(tab => tab.hash === '#' + section);
        if (link) link.hidden = data.length === 0;
        if (postId) {
            if (key === 'blog') {
                if (!data.length) return location.replace(location.pathname);
                renderPost(data.find(item => postKey(item) === postId));
            }
            return;
        }
        if (label) {
            return data.map(item => ({
                start: Date.parse(String(item.startYear || '')) || 0,
                card: timelineCard(key, item),
            }));
        }
        target.parentElement.hidden = data.length === 0;
        if (!data.length) return;
        if (key === 'certificates') renderCertificates(target, data);
        if (key === 'achievements') renderAchievements(target, data);
        if (key === 'blog') target.append(...data.map(blogCard));
    } catch (error) {
        console.error(path, error);
        const message = document.querySelector('#notice');
        message.hidden = false;
        message.append(element('p', 'Unable to load ' + path + '. Check the file and refresh.'));
        return [];
    }
}

async function loadTimeline() {
    const lists = await Promise.all(['experience', 'education'].map(loadContent));
    const entries = lists.flat().sort((a, b) => b.start - a.start);
    const timeline = document.querySelector('#timeline');
    timeline.replaceChildren(...entries.map(entry => entry.card));
    if (!entries.length) timeline.append(element('p', 'No experience or education entries yet.'));
}

function safeUrl(value) {
    if (!value) return;
    try {
        const url = new URL(value, document.baseURI);
        if (['http:', 'https:'].includes(url.protocol)) return url.href;
    } catch {
        console.warn('Invalid portfolio link', value);
    }
}

function addLink(parent, value, label = 'View details') {
    const href = safeUrl(value);
    if (!href) return;
    const link = element('a', label);
    link.href = href;
    parent.append(link);
}

const preview = document.querySelector('#preview');
preview.onclick = event => {
    if (event.target === preview) preview.close();
};

function imageButton(title, url, thumbnail = false) {
    const button = element('button', thumbnail ? '' : 'View Certificate ↗');
    if (thumbnail) {
        const img = document.createElement('img');
        img.src = url;
        img.alt = title;
        button.append(img);
    }
    button.onclick = () => {
        preview.querySelector('strong').textContent = title;
        const img = preview.querySelector('img');
        img.src = url;
        img.alt = title;
        preview.showModal();
    };
    return button;
}

function certificateCard(item) {
    const card = element('article', '');
    const top = element('div', '');
    top.className = 'credential';
    top.innerHTML = '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2 3 6v6q0 6 9 10 9-4 9-10V6Z M12 7v5l4 2"/></svg>';
    if (item.verified === true) top.append(element('span', 'Verified'));
    card.append(top, element('h4', item.title));
    if (item.issuer) card.append(element('p', item.issuer));
    const dates = element('div', '');
    dates.className = 'tags';
    const issued = item.date || item.issued_at;
    const expires = item.expires || item.expires_at;
    if (issued) dates.append(element('span', 'Issued ' + issued));
    if (expires) dates.append(element('span', 'Expires ' + expires));
    if (dates.childElementCount) card.append(dates);
    const id = item.credentialId || item.credential_id;
    if (id) card.append(element('small', 'Credential ID: ' + id));
    if (item.description) card.append(element('p', item.description));
    const link = item.url || item.credential_url;
    const image = safeUrl(item.image || item.certificate_image_url);
    if (image) card.append(imageButton(item.title, image));
    addLink(card, link, item.linkText || (image ? 'View credential' : 'View Certificate ↗'));
    return card;
}

function renderCertificates(target, entries) {
    const track = element('div', '');
    track.className = 'slides';
    const controls = element('div', '');
    controls.className = 'slide-controls';
    const slides = [];
    for (let i = 0; i < entries.length; i += 2) {
        const slide = element('div', '');
        slide.className = 'cards';
        slide.append(...entries.slice(i, i + 2).map(certificateCard));
        slides.push(slide);
        track.append(slide);
    }
    target.append(track);
    if (slides.length < 2) return;
    let active = 0;
    function show(index) {
        active = index;
        track.style.transform = 'translateX(-' + index * 100 + '%)';
        slides.forEach((slide, i) => {
            slide.inert = index !== i;
            controls.children[i].setAttribute('aria-pressed', String(index === i));
        });
    }
    slides.forEach((slide, index) => {
        const button = element('button', '');
        button.setAttribute('aria-label', 'Certificate slide ' + (index + 1));
        button.onclick = () => show(index);
        controls.append(button);
    });
    target.append(controls);
    show(0);
    setInterval(() => {
        if (document.hidden || preview.open || target.matches(':hover, :focus-within') ||
            matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        show((active + 1) % slides.length);
    }, 6000);
}

function renderAchievements(target, entries) {
    const others = element('div', '');
    entries.slice(0, 6).forEach((item, index) => {
        const card = element('article', '');
        const label = element('p', index ? 'Achievement' : 'Featured Achievement');
        label.className = 'label';
        card.append(label, element(index ? 'h4' : 'h3', item.title));
        const date = item.date || item.achieved_at;
        if (date) card.append(element('small', date));
        const summary = item.description || item.summary;
        if (summary && !index) card.append(element('p', summary));
        addLink(card, item.url || item.project_url, item.linkText || (index ? 'Open' : 'View Project →'));
        (index ? others : target).append(card);
    });
    if (others.childElementCount) target.append(others);
}

function postKey(item) {
    return item.slug || item.title;
}

function blogCard(item) {
    const card = element('article', '');
    const date = item.date || item.published_at;
    if (date) card.append(element('small', date));
    card.append(element('h3', item.title));
    const excerpt = item.description || item.excerpt;
    if (excerpt) card.append(element('p', excerpt));
    if (item.content) addLink(card, '?post=' + encodeURIComponent(postKey(item)), 'Read article');
    else addLink(card, item.url, item.linkText || 'Read article');
    return card;
}

function articleBody(text) {
    const body = element('div', '');
    body.className = 'panel post-body';
    if (!/<(p|h[23]|ul|ol|li|blockquote|strong|em|b|i|a|br|pre|code)\b[^>]*>/i.test(text)) {
        body.classList.add('plain');
        for (const paragraph of text.trim().split(/\r?\n\s*\r?\n/)) {
            body.append(element('p', paragraph));
        }
        return body;
    }

    // Rebuild the original editor's formatting without copying arbitrary attributes.
    const template = document.createElement('template');
    template.innerHTML = text;
    const allowed = new Set(['p', 'h2', 'h3', 'ul', 'ol', 'li', 'blockquote',
        'strong', 'em', 'b', 'i', 'a', 'br', 'pre', 'code', 'u', 's']);
    function appendContent(source, parent) {
        for (const node of source.childNodes) {
            if (node.nodeType === Node.TEXT_NODE) {
                parent.append(node.data);
            } else if (node.nodeType === Node.ELEMENT_NODE) {
                if (node.matches('script, style, iframe, object, svg, math')) continue;
                if (!allowed.has(node.localName)) {
                    appendContent(node, parent);
                    continue;
                }
                const child = document.createElement(node.localName);
                if (node.localName === 'a') {
                    const href = safeUrl(node.getAttribute('href'));
                    if (href) child.href = href;
                }
                appendContent(node, child);
                parent.append(child);
            }
        }
    }
    appendContent(template.content, body);
    return body;
}

function renderPost(item) {
    const post = element('article', '');
    post.id = 'post';
    const intro = element('header', '');
    intro.className = 'panel';
    addLink(intro, location.pathname + '#blog', '← Back to blog');
    const title = item?.title || 'Article unavailable';
    document.title = title + ' | Blog';
    intro.append(element('h1', title));
    post.append(intro);
    document.querySelector('main').append(post);
    if (!item) return;
    const canonical = document.querySelector('link[rel="canonical"]');
    canonical.href = new URL('?post=' + encodeURIComponent(postKey(item)), canonical.href).href;
    document.querySelector('meta[property="og:url"]').content = canonical.href;
    document.querySelector('meta[property="og:title"]').content = title;
    document.querySelector('meta[property="og:type"]').content = 'article';

    const body = articleBody(item.content || '');
    post.append(body);
    const words = body.innerText.match(/\S+/g)?.length || 0;
    const meta = element('div', '');
    meta.className = 'post-meta';
    const date = item.date || item.published_at;
    if (date) meta.append(element('span', date));
    meta.append(element('span', words + (words === 1 ? ' word' : ' words')));
    intro.append(meta);
    const excerpt = item.description || item.excerpt;
    document.querySelector('meta[name="description"]').content = excerpt || title;
    document.querySelector('meta[property="og:description"]').content = excerpt || title;
    if (excerpt) intro.append(element('p', excerpt));
    addLink(body, item.url, item.linkText);
    const gallery = element('div', '');
    gallery.className = 'gallery';
    const images = item.images || item.image || item.image_url || [];
    const files = Array.isArray(images) ? images : images.split(/[,\n]/);
    for (const url of files.map(safeUrl).filter(Boolean).slice(0, 7)) {
        gallery.append(imageButton(title, url, true));
    }
    if (gallery.childElementCount) post.append(gallery);
}


if (location.protocol === 'file:') {
    const notice = document.querySelector('#notice');
    notice.hidden = false;
    notice.textContent = 'To load the portfolio data, start the local server described in README.md and open http://127.0.0.1:8000/.';
} else if (postId) {
    document.querySelectorAll('main > section').forEach(section => section.remove());
    loadContent('profile');
    loadContent('achievements');
    loadContent('blog');
} else {
    const initialHash = location.hash;
    Promise.all([loadTimeline(), ...['profile', 'certificates', 'achievements', 'blog'].map(loadContent)]).then(() => {
        // Restore incoming section links after the content changes the page height.
        if (initialHash && location.hash === initialHash) {
            const destination = document.getElementById(initialHash.slice(1));
            if (destination?.closest('[hidden]')) history.replaceState(null, '', location.pathname + location.search);
            else destination?.scrollIntoView({ behavior: 'instant' });
        }
        highlightSection();
    });
}
