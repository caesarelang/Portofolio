import './bootstrap';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealItems = document.querySelectorAll('.reveal');

if (reducedMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
} else {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => revealObserver.observe(item));
}

const roleElement = document.querySelector('.typed-role');

if (roleElement && !reducedMotion) {
    const roles = (roleElement.dataset.roles || '').split('|').filter(Boolean);
    let roleIndex = 0;
    let characterIndex = 0;
    let deleting = false;

    const typeRole = () => {
        if (roles.length === 0) return;

        const role = roles[roleIndex];
        characterIndex += deleting ? -1 : 1;
        roleElement.textContent = role.slice(0, characterIndex);

        if (!deleting && characterIndex === role.length) {
            deleting = true;
            window.setTimeout(typeRole, 1550);
            return;
        }

        if (deleting && characterIndex === 0) {
            deleting = false;
            roleIndex = (roleIndex + 1) % roles.length;
        }

        window.setTimeout(typeRole, deleting ? 38 : 75);
    };

    window.setTimeout(typeRole, 500);
} else if (roleElement) {
    roleElement.textContent = (roleElement.dataset.roles || '').split('|')[0] || '';
}

const navigationLinks = [...document.querySelectorAll('.nav-links [data-section]')];
const navigationSections = navigationLinks
    .map((link) => document.getElementById(link.dataset.section))
    .filter(Boolean);

const setActiveNavigation = (sectionId) => {
    navigationLinks.forEach((link) => {
        const isActive = link.dataset.section === sectionId;
        link.classList.toggle('is-active', isActive);

        if (isActive) {
            link.setAttribute('aria-current', 'location');
        } else {
            link.removeAttribute('aria-current');
        }
    });
};

if (navigationLinks.length && navigationSections.length) {
    const updateActiveNavigation = () => {
        const marker = window.innerHeight * 0.45;
        let currentSection = navigationSections[0];

        navigationSections.forEach((section) => {
            if (section.getBoundingClientRect().top <= marker) currentSection = section;
        });

        setActiveNavigation(currentSection.id);
    };

    navigationLinks.forEach((link) => {
        link.addEventListener('click', () => setActiveNavigation(link.dataset.section));
    });

    let navigationFrame = null;
    window.addEventListener('scroll', () => {
        if (navigationFrame !== null) return;

        navigationFrame = window.requestAnimationFrame(() => {
            navigationFrame = null;
            updateActiveNavigation();
        });
    }, { passive: true });

    window.addEventListener('resize', updateActiveNavigation);
    updateActiveNavigation();
}

const filterButtons = document.querySelectorAll('.filter-button');
const projectStage = document.querySelector('.projects-stage');
const projectCards = [...document.querySelectorAll('.project-card')];
const projectDots = document.querySelector('.project-dots');
const projectDialog = document.querySelector('.project-dialog');
let activeFilter = 'all';
let activeProject = 0;
let visibleProjects = projectCards;
let pointerStart = null;
let suppressCardClick = false;

const renderProjectSlider = () => {
    if (!projectStage) return;

    visibleProjects = projectCards.filter((card) => activeFilter === 'all' || card.dataset.category === activeFilter);
    activeProject = Math.min(activeProject, Math.max(visibleProjects.length - 1, 0));
    projectStage.style.setProperty('--project-count', String(visibleProjects.length));

    visibleProjects.forEach((card, index) => {
        const offset = index - activeProject;
        const isCurrent = offset === 0;
        card.classList.toggle('is-current', isCurrent);
        card.classList.toggle('is-nearby', Math.abs(offset) === 1);
        card.classList.toggle('is-visible', Math.abs(offset) <= 1);
        card.setAttribute('aria-hidden', String(Math.abs(offset) > 1));
        card.setAttribute('aria-label', `${card.dataset.title}, ${isCurrent ? 'proyek aktif' : 'pilih proyek'}`);
        card.tabIndex = isCurrent ? 0 : -1;
        card.style.setProperty('--card-x', `${offset * 80}%`);
        card.style.setProperty('--card-rotation', `${offset * -19}deg`);
        card.style.setProperty('--card-depth', `${Math.max(0, 1 - Math.abs(offset)) * -80}px`);
    });

    projectCards.filter((card) => !visibleProjects.includes(card)).forEach((card) => {
        card.classList.remove('is-current', 'is-nearby', 'is-visible');
        card.setAttribute('aria-hidden', 'true');
        card.tabIndex = -1;
    });

    const currentLabel = document.querySelector('[data-project-current]');
    const totalLabel = document.querySelector('[data-project-total]');
    const progress = document.querySelector('[data-project-progress]');
    if (currentLabel) currentLabel.textContent = String(activeProject + 1).padStart(2, '0');
    if (totalLabel) totalLabel.textContent = String(visibleProjects.length).padStart(2, '0');
    if (progress) progress.style.transform = `scaleX(${visibleProjects.length ? (activeProject + 1) / visibleProjects.length : 0})`;

    if (projectDots) {
        projectDots.replaceChildren();
        visibleProjects.forEach((card, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'project-dot';
            dot.setAttribute('aria-label', `Lihat proyek ${index + 1}: ${card.dataset.title}`);
            dot.setAttribute('aria-current', String(index === activeProject));
            dot.addEventListener('click', () => {
                activeProject = index;
                renderProjectSlider();
            });
            projectDots.append(dot);
        });
    }
};

const moveProject = (direction) => {
    if (visibleProjects.length < 2) return;
    activeProject = (activeProject + direction + visibleProjects.length) % visibleProjects.length;
    renderProjectSlider();
};

filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
        activeFilter = button.dataset.filter || 'all';
        activeProject = 0;
        filterButtons.forEach((filterButton) => {
            const isActive = filterButton === button;
            filterButton.classList.toggle('is-active', isActive);
            filterButton.setAttribute('aria-pressed', String(isActive));
        });
        renderProjectSlider();
    });
});

document.querySelector('[data-project-prev]')?.addEventListener('click', () => moveProject(-1));
document.querySelector('[data-project-next]')?.addEventListener('click', () => moveProject(1));
renderProjectSlider();

const openProjectDialog = (card) => {
    if (!projectDialog || typeof projectDialog.showModal !== 'function') return;

    const title = projectDialog.querySelector('[data-dialog-title]');
    const category = projectDialog.querySelector('[data-dialog-category]');
    const description = projectDialog.querySelector('[data-dialog-description]');
    const stack = projectDialog.querySelector('[data-dialog-stack]');
    const link = projectDialog.querySelector('[data-dialog-link]');
    const icon = card.querySelector('.project-icon i');
    const dialogIcon = projectDialog.querySelector('.dialog-icon i');

    if (title) title.textContent = card.dataset.title || '';
    if (category) category.textContent = `${card.dataset.category || ''} · PILIHAN KARYA`;
    if (description) description.textContent = card.dataset.description || '';
    if (stack) {
        stack.replaceChildren(...(card.dataset.stack || '').split('|').filter(Boolean).map((technology) => {
            const tag = document.createElement('span');
            tag.textContent = technology;
            return tag;
        }));
    }
    if (link) link.href = `https://github.com/caesarelang/${card.dataset.url || ''}`;
    if (icon && dialogIcon) dialogIcon.className = icon.className;
    projectDialog.showModal();
};

projectCards.forEach((card) => {
    card.setAttribute('role', 'button');
    card.addEventListener('click', () => {
        if (suppressCardClick || card.getAttribute('aria-hidden') === 'true') return;
        openProjectDialog(card);
    });
    card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            openProjectDialog(card);
        }
    });
});

document.querySelector('.dialog-close')?.addEventListener('click', () => projectDialog?.close());
projectDialog?.addEventListener('click', (event) => {
    if (event.target === projectDialog) projectDialog.close();
});

projectStage?.addEventListener('pointerdown', (event) => {
    pointerStart = { x: event.clientX, y: event.clientY };
});

projectStage?.addEventListener('pointerup', (event) => {
    if (!pointerStart) return;
    const distanceX = event.clientX - pointerStart.x;
    const distanceY = event.clientY - pointerStart.y;
    pointerStart = null;

    if (Math.abs(distanceX) > 45 && Math.abs(distanceX) > Math.abs(distanceY)) {
        suppressCardClick = true;
        moveProject(distanceX < 0 ? 1 : -1);
        window.setTimeout(() => { suppressCardClick = false; }, 250);
    }
});

projectStage?.addEventListener('pointercancel', () => { pointerStart = null; });
projectStage?.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowRight') {
        event.preventDefault();
        moveProject(1);
    }
    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        moveProject(-1);
    }
});

const heroVisual = document.querySelector('.hero-art');
const finePointer = window.matchMedia('(pointer: fine)').matches;

if (heroVisual && finePointer && !reducedMotion) {
    heroVisual.addEventListener('pointermove', (event) => {
        const bounds = heroVisual.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width;
        const y = (event.clientY - bounds.top) / bounds.height;
        heroVisual.style.setProperty('--tilt-x', `${(0.5 - y) * 5}deg`);
        heroVisual.style.setProperty('--tilt-y', `${(x - 0.5) * 7}deg`);
    });
    heroVisual.addEventListener('pointerleave', () => {
        heroVisual.style.setProperty('--tilt-x', '0deg');
        heroVisual.style.setProperty('--tilt-y', '0deg');
    });
}
