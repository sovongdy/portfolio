import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

if (window.location.pathname === '/') {
    const navTabs = Array.from(document.querySelectorAll('.js-nav-tab[data-nav-target]'));
    const sections = Array.from(document.querySelectorAll('[data-section]'));
    const headerOffset = 140;
    let ticking = false;

    const setActiveTab = (sectionId) => {
        navTabs.forEach((tab) => {
            const isActive = tab.dataset.navTarget === sectionId;
            tab.classList.toggle('bg-white/80', isActive);
            tab.classList.toggle('text-cyan-500', isActive);
            tab.classList.toggle('!text-cyan-500', isActive);
            tab.classList.toggle('ring-1', isActive);
            tab.classList.toggle('ring-white/70', isActive);
            tab.classList.toggle('shadow-sm', isActive);
            tab.classList.toggle('text-slate-600', !isActive);
            tab.classList.toggle('!text-slate-600', !isActive);

            tab.classList.toggle('dark:bg-slate-800', isActive);
            tab.classList.toggle('dark:text-cyan-300', isActive);
            tab.classList.toggle('dark:!text-cyan-300', isActive);
            tab.classList.toggle('dark:ring-slate-700', isActive);
            tab.classList.toggle('dark:text-slate-300', !isActive);
            tab.classList.toggle('dark:!text-slate-300', !isActive);
            tab.classList.toggle('dark:hover:bg-slate-800', !isActive);
            tab.classList.toggle('dark:hover:text-white', !isActive);
        });
    };

    const replaceHash = (sectionId) => {
        if (window.location.hash === `#${sectionId}`) {
            return;
        }
        history.replaceState(null, '', `#${sectionId}`);
    };

    const getActiveSectionId = () => {
        if (!sections.length) {
            return null;
        }

        const scrollTop = window.scrollY + headerOffset + 1;
        let activeSection = sections[0];

        for (const section of sections) {
            if (section.offsetTop <= scrollTop) {
                activeSection = section;
            } else {
                break;
            }
        }
        return activeSection?.getAttribute('data-section') || null;
    };

    const updateActiveFromScroll = () => {
        const sectionId = getActiveSectionId();
        if (!sectionId) {
            return;
        }

        setActiveTab(sectionId);
        replaceHash(sectionId);
    };

    const scheduleScrollUpdate = () => {
        if (ticking) {
            return;
        }
        ticking = true;
        window.requestAnimationFrame(() => {
            updateActiveFromScroll();
            ticking = false;
        });
    };

    const scrollToSection = (sectionId, smooth = true) => {
        const target = document.querySelector(`[data-section="${sectionId}"]`);
        if (!target) {
            return;
        }

        const top = Math.max(0, target.getBoundingClientRect().top + window.scrollY - headerOffset);
        window.scrollTo({ top, behavior: smooth ? 'smooth' : 'auto' });
        setActiveTab(sectionId);
        replaceHash(sectionId);
    };

    navTabs.forEach((tab) => {
        tab.addEventListener('click', (event) => {
            const targetId = tab.dataset.navTarget;
            if (targetId) {
                event.preventDefault();
                scrollToSection(targetId, true);
            }
        });
    });

    window.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    window.addEventListener('resize', scheduleScrollUpdate);
    window.addEventListener('hashchange', () => {
        const sectionId = window.location.hash?.replace('#', '');
        if (sectionId) {
            scrollToSection(sectionId, false);
        }
    });

    window.addEventListener('load', () => {
        const sectionId = window.location.hash?.replace('#', '');
        if (sectionId) {
            scrollToSection(sectionId, false);
            return;
        }
        updateActiveFromScroll();
    });
}

