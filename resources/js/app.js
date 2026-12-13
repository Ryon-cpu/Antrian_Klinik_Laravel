const toastContainer = document.createElement('ul');
toastContainer.className = 'app-toast-stack';
toastContainer.setAttribute('aria-label', 'Notifikasi');
toastContainer.setAttribute('aria-live', 'polite');
toastContainer.setAttribute('aria-relevant', 'additions text');
document.body.append(toastContainer);

const activeToasts = [];
let areToastsExpanded = false;

const toastIcons = {
    default: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v5m0-8h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    success: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="m8 12 2.5 2.5L16 9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    info: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v5m0-8h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    warning: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 4.3 2.9 17.1A2 2 0 0 0 4.6 20h14.8a2 2 0 0 0 1.7-2.9L13.7 4.3a2 2 0 0 0-3.4 0Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 9v4m0 3h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    danger: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 8v5m0 3h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
};

const positionToasts = () => {
    let expandedOffset = 0;

    activeToasts.forEach((toast, index) => {
        const offset = areToastsExpanded ? expandedOffset : index * 12;
        const scale = areToastsExpanded ? 1 : Math.max(0.82, 1 - index * 0.06);
        toast.element.style.setProperty('--toast-offset', `${offset}px`);
        toast.element.style.setProperty('--toast-scale', scale);
        toast.element.style.zIndex = String(100 - index);

        if (areToastsExpanded) {
            expandedOffset += toast.element.offsetHeight + 12;
        }
    });

    const stackHeight = activeToasts.length === 0
        ? 0
        : areToastsExpanded
            ? expandedOffset - 12
            : activeToasts[0].element.offsetHeight + Math.min(activeToasts.length - 1, 3) * 12;
    toastContainer.style.height = `${Math.max(0, stackHeight)}px`;
    toastContainer.dataset.expanded = String(areToastsExpanded);
};

const removeToast = (toast, immediately = false) => {
    if (toast.removing) {
        return;
    }

    toast.removing = true;
    window.clearTimeout(toast.timeoutId);

    const finishRemoval = () => {
        toast.element.remove();
        const index = activeToasts.indexOf(toast);
        if (index !== -1) {
            activeToasts.splice(index, 1);
        }
        positionToasts();
    };

    if (immediately) {
        finishRemoval();
        return;
    }

    toast.element.classList.add('is-leaving');
    window.setTimeout(finishRemoval, 250);
};

toastContainer.addEventListener('mouseenter', () => {
    areToastsExpanded = true;
    positionToasts();
});
toastContainer.addEventListener('mouseleave', () => {
    areToastsExpanded = false;
    positionToasts();
});

window.toast = (message, options = {}) => {
    const requestedType = options.type === 'error' ? 'danger' : options.type;
    const type = Object.hasOwn(toastIcons, requestedType) ? requestedType : 'default';
    const toastElement = document.createElement('li');
    toastElement.className = `app-toast app-toast--${type}`;
    toastElement.setAttribute('role', type === 'danger' ? 'alert' : 'status');

    const card = document.createElement('div');
    card.className = 'app-toast-card';
    const icon = document.createElement('span');
    icon.className = 'app-toast-icon';
    icon.innerHTML = toastIcons[type];
    card.append(icon);

    const content = document.createElement('div');
    content.className = 'app-toast-content';
    const title = document.createElement('p');
    title.className = 'app-toast-title';
    title.textContent = String(message || '');
    content.append(title);

    if (options.description) {
        const description = document.createElement('p');
        description.className = 'app-toast-description';
        description.textContent = String(options.description);
        content.append(description);
    }

    if (Array.isArray(options.actions) && options.actions.length > 0) {
        const actions = document.createElement('div');
        actions.className = 'app-toast-actions';
        options.actions.forEach((action) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = action.label;
            button.className = `app-toast-action app-toast-action--${action.variant === 'danger' ? 'danger' : 'secondary'}`;
            button.addEventListener('click', async () => {
                button.disabled = true;
                try {
                    if (typeof action.onClick === 'function') {
                        await action.onClick();
                    }
                    if (action.dismiss !== false) {
                        removeToast(toast);
                    }
                } catch (error) {
                    window.toast(error.message || 'Tindakan tidak dapat diproses.', { type: 'danger' });
                } finally {
                    button.disabled = false;
                }
            });
            actions.append(button);
        });
        content.append(actions);
    }

    card.append(content);
    const closeButton = document.createElement('button');
    closeButton.type = 'button';
    closeButton.className = 'app-toast-close';
    closeButton.setAttribute('aria-label', 'Tutup notifikasi');
    closeButton.innerHTML = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';

    const toast = {
        element: toastElement,
        timeoutId: null,
        removing: false,
    };

    closeButton.addEventListener('click', () => removeToast(toast));
    card.append(closeButton);
    toastElement.append(card);
    toastElement.style.setProperty('--toast-offset', '-16px');
    toastElement.style.setProperty('--toast-scale', '1');
    activeToasts.unshift(toast);
    toastContainer.prepend(toastElement);

    while (activeToasts.length > 4) {
        removeToast(activeToasts[activeToasts.length - 1], true);
    }

    window.requestAnimationFrame(() => {
        window.requestAnimationFrame(() => {
            if (toast.removing) {
                return;
            }

            toastElement.classList.add('is-visible');
            positionToasts();
        });
    });

    const duration = Number.isFinite(options.duration) ? options.duration : 4500;
    if (duration > 0) {
        toast.timeoutId = window.setTimeout(() => removeToast(toast), duration);
    }

    return toast;
};

const notify = (message, type = 'info', description = '') => {
    window.toast(message, { type, description });
};

const notifyInvalidForm = (form) => {
    if (form.checkValidity()) {
        return false;
    }

    const invalidField = Array.from(form.elements).find((field) => field.willValidate && !field.validity.valid);
    if (!invalidField) {
        return false;
    }

    invalidField.focus();
    const fieldLabel = invalidField.labels?.[0]?.textContent.replace(/\s+/g, ' ').trim();
    notify(fieldLabel ? `Lengkapi kolom "${fieldLabel}".` : 'Periksa kembali data yang wajib diisi.', 'warning');

    return true;
};

const typewriter = document.querySelector('[data-typewriter]');

if (typewriter) {
    const cursor = document.querySelector('[data-typewriter-cursor]');
    const phrases = ['mulai dari sini.', 'lebih mudah.', 'untuk keluarga Anda.'];
    let phraseIndex = 0;
    let characterIndex = 0;
    let direction = 'forward';

    typewriter.textContent = '';

    const typeNextCharacter = () => {
        const phrase = phrases[phraseIndex];

        if (direction === 'forward') {
            characterIndex += 1;
            typewriter.textContent = phrase.substring(0, characterIndex);

            if (characterIndex === phrase.length) {
                direction = 'backward';
                window.setTimeout(typeNextCharacter, 1500);
                return;
            }
        } else {
            characterIndex -= 1;
            typewriter.textContent = phrase.substring(0, characterIndex);

            if (characterIndex === 0) {
                direction = 'forward';
                phraseIndex = (phraseIndex + 1) % phrases.length;
                window.setTimeout(typeNextCharacter, 20);
                return;
            }
        }

        window.setTimeout(typeNextCharacter, 110);
    };

    window.setTimeout(typeNextCharacter, 110);
    window.setInterval(() => cursor.classList.toggle('invisible'), 550);
}

const floatingNavbar = document.querySelector('#floating-navbar');

if (floatingNavbar && document.querySelector('.patient-portal')) {
    const desktopViewport = window.matchMedia('(min-width: 1024px)');
    const mobileNavigation = floatingNavbar.querySelector('[data-mobile-navigation]');
    const mobileNavigationToggle = floatingNavbar.querySelector('[data-mobile-navigation-toggle]');
    let isNavbarHovered = false;
    let scrollAnimationFrame = null;

    const setMobileNavigationOpen = (isOpen) => {
        mobileNavigation.classList.toggle('hidden', !isOpen);
        mobileNavigationToggle.setAttribute('aria-expanded', String(isOpen));
        mobileNavigationToggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi utama' : 'Buka navigasi utama');
        mobileNavigationToggle.querySelector('[data-mobile-menu-icon]').classList.toggle('hidden', isOpen);
        mobileNavigationToggle.querySelector('[data-mobile-close-icon]').classList.toggle('hidden', !isOpen);
    };

    const shouldShrinkNavbar = () => {
        if (!desktopViewport.matches || isNavbarHovered) {
            return false;
        }

        const shrinkThreshold = floatingNavbar.dataset.shrunk === 'true' ? 16 : 32;
        return window.scrollY > shrinkThreshold;
    };
    const setNavbarShrunk = (shrunk) => {
        const nextState = String(shrunk);
        if (floatingNavbar.dataset.shrunk !== nextState) {
            floatingNavbar.dataset.shrunk = nextState;
        }
    };

    floatingNavbar.addEventListener('mouseenter', () => {
        isNavbarHovered = true;
        setNavbarShrunk(false);
    });
    floatingNavbar.addEventListener('mouseleave', () => {
        isNavbarHovered = false;
        setNavbarShrunk(shouldShrinkNavbar());
    });
    window.addEventListener('scroll', () => {
        if (scrollAnimationFrame !== null) {
            return;
        }

        scrollAnimationFrame = window.requestAnimationFrame(() => {
            setNavbarShrunk(shouldShrinkNavbar());
            scrollAnimationFrame = null;
        });
    }, { passive: true });
    mobileNavigationToggle.addEventListener('click', () => {
        setMobileNavigationOpen(mobileNavigationToggle.getAttribute('aria-expanded') !== 'true');
    });
    floatingNavbar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMobileNavigationOpen(false));
    });
    document.addEventListener('click', (event) => {
        if (mobileNavigationToggle.getAttribute('aria-expanded') === 'true' && !floatingNavbar.contains(event.target)) {
            setMobileNavigationOpen(false);
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileNavigationToggle.getAttribute('aria-expanded') === 'true') {
            setMobileNavigationOpen(false);
            mobileNavigationToggle.focus();
        }
    });
    desktopViewport.addEventListener('change', (event) => {
        if (event.matches) {
            setMobileNavigationOpen(false);
        }
        setNavbarShrunk(shouldShrinkNavbar());
    });
    setNavbarShrunk(shouldShrinkNavbar());
}

const dashboard = document.querySelector('.petugas-dashboard');

if (dashboard) {
    const practiceToggle = document.querySelector('#practice-toggle');
    const mobileSidebar = window.matchMedia('(max-width: 1023px)');
    const sidebarProvider = dashboard;
    const sidebar = document.querySelector('#admin-sidebar');
    const sidebarOverlay = document.querySelector('#sidebar-overlay');
    const sidebarTrigger = dashboard.querySelector('[data-sidebar-trigger]');
    let mobileSidebarScrollPosition = 0;

    const setMobileSidebarOpen = (isOpen, restoreScroll = true) => {
        const wasOpen = sidebarTrigger.getAttribute('aria-expanded') === 'true';
        if (isOpen && !wasOpen) {
            mobileSidebarScrollPosition = window.scrollY;
            document.body.style.position = 'fixed';
            document.body.style.top = `-${mobileSidebarScrollPosition}px`;
            document.body.style.left = '0';
            document.body.style.right = '0';
            document.body.style.width = '100%';
        } else if (!isOpen && wasOpen) {
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.left = '';
            document.body.style.right = '';
            document.body.style.width = '';
            if (restoreScroll) {
                window.scrollTo(0, mobileSidebarScrollPosition);
            }
        }

        sidebar.classList.toggle('-translate-x-full', !isOpen);
        sidebar.classList.toggle('translate-x-0', isOpen);
        sidebarOverlay.classList.toggle('hidden', !isOpen);
        sidebarTrigger.setAttribute('aria-expanded', String(isOpen));
    };

    const setActiveStaffSection = (sectionName) => {
        const views = dashboard.querySelectorAll('[data-staff-view]');
        let sectionExists = false;

        views.forEach((view) => {
            const isActive = view.dataset.staffView === sectionName;
            view.classList.toggle('hidden', !isActive);
            sectionExists = sectionExists || isActive;
        });

        if (!sectionExists) {
            return false;
        }

        const activeLink = sidebar.querySelector(`[data-section-link="${sectionName}"]`);
        sidebar.querySelectorAll('[data-section-link]').forEach((link) => {
            link.removeAttribute('aria-current');
            link.classList.remove('bg-[#8FB4E3]', 'font-bold', 'text-[#0C1B33]');
            link.classList.add('text-[#8793A8]', 'hover:bg-[#8FB4E3]/10', 'hover:text-[#EEF1F6]');
        });

        if (activeLink) {
            activeLink.setAttribute('aria-current', 'page');
            activeLink.classList.remove('text-[#8793A8]', 'hover:bg-[#8FB4E3]/10', 'hover:text-[#EEF1F6]');
            activeLink.classList.add('bg-[#8FB4E3]', 'font-bold', 'text-[#0C1B33]');
            dashboard.querySelector('[data-page-title]').textContent = activeLink.title;
        }

        return true;
    };

    const sectionFromLocation = () => {
        const currentLink = Array.from(sidebar.querySelectorAll('[data-section-link]'))
            .find((link) => link.hash === window.location.hash);

        return currentLink?.dataset.sectionLink || 'dashboard';
    };

    setActiveStaffSection(sectionFromLocation());

    sidebarTrigger.addEventListener('click', () => {
        if (mobileSidebar.matches) {
            setMobileSidebarOpen(sidebarTrigger.getAttribute('aria-expanded') !== 'true');
            return;
        }

        sidebarProvider.dataset.state = sidebarProvider.dataset.state === 'collapsed' ? 'expanded' : 'collapsed';
    });

    sidebarOverlay.addEventListener('click', () => setMobileSidebarOpen(false));
    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', (event) => {
            const sectionLink = link.dataset.sectionLink;
            const isCurrentSection = sectionLink === sectionFromLocation();
            if (mobileSidebar.matches) setMobileSidebarOpen(false, isCurrentSection);

            if (!sectionLink || !setActiveStaffSection(sectionLink)) {
                return;
            }

            event.preventDefault();
            if (window.location.hash !== link.hash) {
                window.history.pushState({ staffSection: sectionLink }, '', link.hash);
            }
            if (!isCurrentSection) {
                window.scrollTo(0, 0);
            }
        });
    });

    const syncStaffSectionFromLocation = () => {
        setActiveStaffSection(sectionFromLocation());
    };
    window.addEventListener('popstate', syncStaffSectionFromLocation);
    window.addEventListener('hashchange', syncStaffSectionFromLocation);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileSidebar.matches) setMobileSidebarOpen(false);
    });

    mobileSidebar.addEventListener('change', () => {
        setMobileSidebarOpen(false);
        sidebarProvider.dataset.state = 'expanded';
    });

    dashboard.querySelectorAll('.queue-status-filter').forEach((filterForm) => {
        filterForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const searchTerm = filterForm.elements.search.value.trim().toLowerCase();
            const selectedDate = filterForm.elements.date.value;
            const queueList = filterForm.dataset.queueList;
            const queueCard = dashboard.querySelector(`#${queueList === 'completed' ? 'selesai-diperiksa' : 'pasien-dibatalkan'}`);
            const queueRows = queueCard.querySelectorAll('[data-queue-row]');
            let visibleRows = 0;

            queueRows.forEach((row) => {
                const matchesSearch = row.dataset.search.includes(searchTerm);
                const matchesDate = row.dataset.date === selectedDate;
                const isVisible = matchesSearch && matchesDate;

                row.classList.toggle('hidden', !isVisible);
                if (isVisible) visibleRows += 1;
            });

            queueCard.querySelector('[data-empty-state]').classList.toggle('hidden', visibleRows > 0);
        });
    });
}

const staffLoginForm = document.querySelector('#staff-login-form');

if (staffLoginForm) {
    const dashboard = document.querySelector('#sidebar-provider');
    const staffPage = dashboard.dataset.staffPage || 'dashboard';
    const loginPanel = document.querySelector('#staff-login');
    const loginButton = staffLoginForm.querySelector('button[type="submit"]');
    const queueDate = document.querySelector('#queue-date');
    const queueSearch = document.querySelector('#queue-search');
    const queueRows = document.querySelector('[data-live-queues]');
    const queueEmpty = document.querySelector('[data-queue-empty]');
    const completedQueueRows = document.querySelector('[data-completed-queues]');
    const completedQueueEmpty = document.querySelector('[data-completed-empty]');
    const completedQueuePagination = document.querySelector('[data-completed-pagination]');
    const cancelledQueueRows = document.querySelector('[data-cancelled-queues]');
    const cancelledQueueEmpty = document.querySelector('[data-cancelled-empty]');
    const cancelledQueuePagination = document.querySelector('[data-cancelled-pagination]');
    const practiceToggle = document.querySelector('#practice-toggle');
    const practiceSummary = document.querySelector('[data-practice-summary]');
    const currentServing = document.querySelector('[data-current-serving]');
    const dashboardCurrentServing = document.querySelector('[data-dashboard-current-serving]');
    const dashboardPracticeSummary = document.querySelector('[data-dashboard-practice]');
    const clinicHoursForm = document.querySelector('#clinic-hours-form');
    const clinicHoursInput = clinicHoursForm.querySelector('[data-operational-hours-input]');
    const clinicNameInput = clinicHoursForm.querySelector('[data-clinic-name]');
    const tokenKey = 'clinic.staff.token';
    const historyPageSize = 10;
    const completedHistoryPage = { current: 1 };
    const cancelledHistoryPage = { current: 1 };
    let token = sessionStorage.getItem(tokenKey);
    let refreshTimer;
    let lastQueueRefreshError = '';
    let historyFilterKey = '';
    let lastQueueRenderKey = '';

    const request = async (path, options = {}) => {
        const headers = new Headers(options.headers || {});
        headers.set('Accept', 'application/json');
        if (token) headers.set('Authorization', `Bearer ${token}`);
        if (options.body) headers.set('Content-Type', 'application/json');

        const response = await fetch(path, { ...options, headers });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || data.error || 'Permintaan tidak dapat diproses.');
        }

        return data;
    };

    const setPracticeStatus = (isOpen) => {
        practiceToggle.dataset.practiceOpen = String(isOpen);
        practiceToggle.textContent = isOpen ? 'Tutup Praktik' : 'Buka Praktik';
        practiceToggle.classList.toggle('border-[#ECC8C2]/40', !isOpen);
        practiceToggle.classList.toggle('text-[#ECC8C2]', !isOpen);
        practiceToggle.classList.toggle('border-[#8FB4E3]/40', isOpen);
        practiceToggle.classList.toggle('text-[#8FB4E3]', isOpen);
        practiceSummary.textContent = isOpen ? 'Praktik sedang dibuka.' : 'Praktik sedang ditutup.';
        dashboardPracticeSummary.textContent = isOpen ? 'Praktik sedang dibuka.' : 'Praktik sedang ditutup.';
    };

    const createActionButton = (label, action, queue, className = '') => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.className = `mr-2 mb-1 rounded-md border border-[#8793A8]/30 px-2 py-1 text-[11px] font-semibold hover:border-[#8FB4E3]/60 ${className}`;
        button.addEventListener('click', async () => {
            button.disabled = true;
            try {
                const result = await action(queue);
                if (result !== false) {
                    if (result && result.message) {
                        notify(result.message, result.data && result.data.status === 'CANCELLED' ? 'warning' : 'success');
                    }
                    try {
                        await loadQueues();
                    } catch (error) {
                        notify(error.message, 'warning');
                    }
                }
            } catch (error) {
                notify(error.message, 'danger');
            } finally {
                button.disabled = false;
            }
        });
        return button;
    };

    const queueActions = (queue) => {
        const actions = document.createElement('div');
        const send = async (path, method = 'POST', body = null) => request(path, {
            method,
            body: body ? JSON.stringify(body) : undefined,
        });
        const prefix = `/api/staff/queues/${queue.id}`;
        const skip = () => send(`${prefix}/skip`);
        const cancel = (item) => {
            window.toast('Konfirmasi pembatalan antrean', {
                type: 'warning',
                description: `Batalkan antrean ${item.queue_code} atas nama ${item.patient_name}?`,
                duration: 0,
                actions: [
                    {
                        label: 'Ya, batalkan',
                        variant: 'danger',
                        onClick: async () => {
                            const result = await send(`${prefix}/cancel`, 'POST', { reason: 'Dibatalkan oleh petugas.' });
                            notify(result.message, 'success');
                            try {
                                await loadQueues();
                            } catch (error) {
                                notify(`Antrean dibatalkan, tetapi daftar antrean tidak dapat diperbarui: ${error.message}`, 'warning');
                            }
                        },
                    },
                    { label: 'Tidak jadi', variant: 'secondary' },
                ],
            });

            return false;
        };

        if (queue.status === 'WAITING') {
            actions.append(
                createActionButton(queue.is_priority ? 'Hapus prioritas' : 'Prioritaskan', (item) => send(`${prefix}/priority`, 'PATCH', { is_priority: !item.is_priority }), queue),
                createActionButton('Lewati', skip, queue),
            );
        } else if (['CALLED', 'SERVING'].includes(queue.status)) {
            actions.append(
                createActionButton('Panggil ulang', () => send(`${prefix}/recall`), queue),
                createActionButton('Selesai', () => send(`${prefix}/complete`), queue),
                createActionButton('Lewati', skip, queue),
            );
        } else if (queue.status === 'SKIPPED') {
            actions.append(
                createActionButton('Panggil', () => send(`${prefix}/call-skipped`), queue),
                createActionButton('Kembalikan', () => send(`${prefix}/call-skipped`, 'POST', { action: 'WAITING' }), queue),
            );
        }

        if (!['COMPLETED', 'CANCELLED'].includes(queue.status)) {
            actions.append(createActionButton('Batalkan', cancel, queue, 'text-[#ECC8C2] hover:border-[#ECC8C2]/50'));
        }

        return actions;
    };

    const renderHistoryPagination = (container, total, currentPage, onPageChange, label) => {
        if (!container) {
            return;
        }

        container.replaceChildren();
        if (total === 0) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');

        const summary = document.createElement('p');
        summary.className = 'text-xs text-[#8793A8]';
        summary.textContent = `Menampilkan ${(currentPage - 1) * historyPageSize + 1} sampai ${Math.min(currentPage * historyPageSize, total)} dari ${total} hasil`;

        const navigation = document.createElement('nav');
        navigation.setAttribute('aria-label', `Navigasi halaman ${label}`);
        const list = document.createElement('ul');
        list.className = 'flex h-9 items-center rounded border border-[#8793A8]/20 bg-[#0C1B33] text-xs text-[#8793A8] divide-x divide-[#8793A8]/20';

        const appendPageButton = (text, page, disabled = false, current = false, responsive = false) => {
            const item = document.createElement('li');
            item.className = responsive ? 'hidden h-full md:block' : 'h-full';

            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = text;
            button.disabled = disabled;
            button.className = [
                'inline-flex h-full items-center px-3 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#8FB4E3]',
                disabled ? 'cursor-not-allowed text-[#8793A8]/50' : 'text-[#8793A8] hover:bg-[#16294A] hover:text-[#EEF1F6]',
                current ? 'bg-[#16294A] font-semibold text-[#EEF1F6]' : '',
            ].join(' ');

            if (current) {
                button.setAttribute('aria-current', 'page');
            }
            if (responsive) {
                button.setAttribute('aria-label', `Halaman ${text}`);
            }
            if (!disabled && !current) {
                button.addEventListener('click', () => onPageChange(page));
            }

            item.append(button);
            list.append(item);
        };

        const appendEllipsis = () => {
            const item = document.createElement('li');
            item.className = 'hidden h-full items-center px-2.5 text-[#8793A8] md:flex';
            item.textContent = '...';
            list.append(item);
        };

        const totalPages = Math.ceil(total / historyPageSize);
        appendPageButton('Sebelumnya', currentPage - 1, currentPage === 1);

        const pages = Array.from(new Set([
            1,
            2,
            3,
            currentPage - 1,
            currentPage,
            currentPage + 1,
            totalPages - 2,
            totalPages - 1,
            totalPages,
        ]))
            .filter((page) => page >= 1 && page <= totalPages)
            .sort((first, second) => first - second);

        pages.forEach((page, index) => {
            if (index > 0 && page - pages[index - 1] > 1) {
                appendEllipsis();
            }
            appendPageButton(String(page), page, false, page === currentPage, true);
        });

        appendPageButton('Berikutnya', currentPage + 1, currentPage === totalPages);
        navigation.append(list);
        container.append(summary, navigation);
    };

    const appendHistoryRows = (target, emptyState, pagination, queues, timestampField, cancelled, pageState) => {
        if (!target || !emptyState || !pagination) {
            return;
        }

        const totalPages = Math.max(1, Math.ceil(queues.length / historyPageSize));
        pageState.current = Math.min(Math.max(pageState.current, 1), totalPages);
        target.replaceChildren();

        queues
            .slice((pageState.current - 1) * historyPageSize, pageState.current * historyPageSize)
            .forEach((queue) => {
                const row = document.createElement('tr');
                row.className = 'border-b border-[#8793A8]/10';
                const patient = document.createElement('td');
                patient.className = 'px-5 py-4';
                patient.textContent = queue.patient_name;
                const code = document.createElement('td');
                code.textContent = queue.queue_code;
                const time = document.createElement('td');
                time.textContent = queue[timestampField]
                    ? new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(new Date(queue[timestampField]))
                    : '-';
                const detail = document.createElement('td');
                detail.className = 'text-[#8793A8]';
                detail.textContent = cancelled ? (queue.cancellation_reason || 'Tidak ada alasan') : 'Selesai';
                row.append(patient, code, time, detail);
                target.append(row);
            });

        emptyState.classList.toggle('hidden', queues.length > 0);
        renderHistoryPagination(
            pagination,
            queues.length,
            pageState.current,
            (page) => {
                pageState.current = page;
                appendHistoryRows(target, emptyState, pagination, queues, timestampField, cancelled, pageState);
            },
            cancelled ? 'pasien dibatalkan' : 'pasien selesai diperiksa',
        );
    };

    const loadQueues = async () => {
        const params = new URLSearchParams({ date: queueDate.value });
        const search = queueSearch.value.trim();
        const nextHistoryFilterKey = `${queueDate.value}\u0000${search}`;
        if (historyFilterKey !== nextHistoryFilterKey) {
            historyFilterKey = nextHistoryFilterKey;
            completedHistoryPage.current = 1;
            cancelledHistoryPage.current = 1;
        }
        if (search) params.set('search', search);
        const statusFilter = queueRows.dataset.queueStatus;
        if (statusFilter) params.set('status', statusFilter);
        const data = await request(`/api/staff/queues?${params}`);

        document.querySelectorAll('[data-summary-total]').forEach((element) => {
            element.textContent = data.summary.total_registered;
        });
        document.querySelectorAll('[data-summary-waiting]').forEach((element) => {
            element.textContent = data.summary.waiting;
        });
        document.querySelectorAll('[data-summary-completed]').forEach((element) => {
            element.textContent = data.summary.completed;
        });
        document.querySelectorAll('[data-summary-skipped]').forEach((element) => {
            element.textContent = data.summary.skipped;
        });
        document.querySelectorAll('[data-summary-cancelled]').forEach((element) => {
            element.textContent = data.summary.cancelled;
        });
        const servingLabel = data.current_active
            ? `${data.current_active.queue_code} — ${data.current_active.patient_name}`
            : 'Belum ada pasien yang dipanggil.';
        currentServing.textContent = servingLabel;
        dashboardCurrentServing.textContent = servingLabel;

        const queueRenderKey = JSON.stringify([nextHistoryFilterKey, data.queues]);
        if (queueRenderKey !== lastQueueRenderKey) {
            lastQueueRenderKey = queueRenderKey;
            queueRows.replaceChildren();
            data.queues.forEach((queue) => {
                const row = document.createElement('tr');
                row.className = 'border-b border-[#8793A8]/10';
                const patient = document.createElement('td');
                patient.className = 'px-5 py-4';
                const patientName = document.createElement('strong');
                patientName.textContent = queue.patient_name;
                patient.append(patientName);
                const patientDetails = document.createElement('small');
                patientDetails.className = 'block text-[#8793A8]';
                patientDetails.textContent = queue.patient_phone || '';
                patient.append(patientDetails);
                if (queue.companion_name) {
                    const companion = document.createElement('small');
                    companion.className = 'block text-[#8793A8]';
                    companion.textContent = `Pendamping: ${queue.companion_name}`;
                    patient.append(companion);
                }

                const code = document.createElement('td');
                code.textContent = queue.queue_code;
                const complaint = document.createElement('td');
                complaint.className = 'max-w-xs whitespace-normal py-3';
                complaint.textContent = `${queue.category} — ${queue.notes || 'Tidak ada catatan'}${queue.medical_notes ? ` | Riwayat: ${queue.medical_notes}` : ''}`;
                const registered = document.createElement('td');
                registered.textContent = queue.registered_at
                    ? new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(new Date(queue.registered_at))
                    : '-';
                const status = document.createElement('td');
                const statusLabel = document.createElement('span');
                statusLabel.className = 'rounded-full bg-[#8FB4E3]/15 px-3 py-1 text-xs text-[#8FB4E3]';
                statusLabel.textContent = queue.status;
                status.append(statusLabel);
                const actions = document.createElement('td');
                actions.className = 'min-w-48 py-3';
                actions.append(queueActions(queue));
                row.append(patient, code, complaint, registered, status, actions);
                queueRows.append(row);
            });
            queueEmpty.classList.toggle('hidden', data.queues.length > 0);

            appendHistoryRows(
                completedQueueRows,
                completedQueueEmpty,
                completedQueuePagination,
                data.queues.filter((queue) => queue.status === 'COMPLETED'),
                'completed_at',
                false,
                completedHistoryPage,
            );
            appendHistoryRows(
                cancelledQueueRows,
                cancelledQueueEmpty,
                cancelledQueuePagination,
                data.queues.filter((queue) => queue.status === 'CANCELLED'),
                'registered_at',
                true,
                cancelledHistoryPage,
            );
        }
    };

    const loadDoctors = async () => {
        const doctorList = document.querySelector('[data-doctor-list]');
        const data = await request('/api/staff/doctors');
        doctorList.replaceChildren();

        if (data.doctors.length === 0) {
            const emptyState = document.createElement('p');
            emptyState.className = 'rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-6 text-sm text-[#8793A8]';
            emptyState.textContent = 'Belum ada data dokter.';
            doctorList.append(emptyState);
            document.querySelector('[data-dashboard-doctor-name]').textContent = 'Belum ada data dokter.';
            document.querySelector('[data-dashboard-doctor-specialization]').textContent = '';
            document.querySelector('[data-dashboard-doctor-schedule]').textContent = '';
            return;
        }

        const dashboardDoctor = data.doctors[0];
        document.querySelector('[data-dashboard-doctor-name]').textContent = dashboardDoctor.full_name;
        document.querySelector('[data-dashboard-doctor-specialization]').textContent = dashboardDoctor.specialization;
        document.querySelector('[data-dashboard-doctor-schedule]').textContent = dashboardDoctor.schedule_info || 'Jadwal belum diatur.';

        data.doctors.forEach((doctor) => {
            const card = document.createElement('article');
            card.className = 'rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-6';

            const name = document.createElement('h2');
            name.className = 'text-lg font-bold';
            name.textContent = doctor.full_name;
            const specialization = document.createElement('p');
            specialization.className = 'mt-1 text-sm text-[#8FB4E3]';
            specialization.textContent = doctor.specialization;
            const schedule = document.createElement('p');
            schedule.className = 'mt-4 rounded-lg bg-[#0C1B33] p-3 text-sm text-[#EEF1F6]';
            schedule.textContent = doctor.schedule_info || 'Jadwal belum diatur.';
            const bio = document.createElement('p');
            bio.className = 'mt-4 text-sm leading-6 text-[#8793A8]';
            bio.textContent = doctor.bio || 'Belum ada deskripsi dokter.';
            const status = document.createElement('span');
            status.className = 'mt-4 inline-flex rounded-full bg-[#8FB4E3]/15 px-3 py-1 text-xs text-[#8FB4E3]';
            status.textContent = doctor.is_active ? 'Aktif' : 'Tidak aktif';

            card.append(name, specialization, schedule, bio, status);
            doctorList.append(card);
        });
    };

    const showDashboard = async (name) => {
        loginPanel.classList.add('hidden');
        dashboard.classList.remove('hidden');
        document.querySelectorAll('[data-staff-name]').forEach((element) => {
            element.textContent = name;
        });

        const initialRequests = [
            loadQueues(),
            request('/api/public/landing-info').then((data) => {
                setPracticeStatus(data.practice_status.is_open);
                clinicNameInput.value = data.clinic.name;
                clinicHoursInput.value = data.clinic.operational_hours || '';
            }),
        ];
        if (document.querySelector('[data-doctor-list]')) {
            initialRequests.push(loadDoctors());
        }

        try {
            await Promise.all(initialRequests);
        } catch (error) {
            notify(error.message, 'danger');
        }
        window.clearInterval(refreshTimer);
        refreshTimer = window.setInterval(() => {
            loadQueues()
                .then(() => {
                    lastQueueRefreshError = '';
                })
                .catch((error) => {
                    if (lastQueueRefreshError !== error.message) {
                        notify(error.message, 'danger');
                        lastQueueRefreshError = error.message;
                    }
                });
        }, 3000);
    };

    staffLoginForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (notifyInvalidForm(staffLoginForm)) {
            return;
        }

        loginButton.disabled = true;
        const formData = new FormData(staffLoginForm);

        try {
            const data = await request('/api/auth/login', {
                method: 'POST',
                body: JSON.stringify(Object.fromEntries(formData.entries())),
            });
            token = data.token;
            sessionStorage.setItem(tokenKey, token);
            await showDashboard(data.user.name);
            notify('Login berhasil.', 'success', `Selamat datang, ${data.user.name}.`);
            staffLoginForm.reset();
        } catch (error) {
            notify(error.message, 'danger');
        } finally {
            loginButton.disabled = false;
        }
    });

    clinicHoursForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submitButton = clinicHoursForm.querySelector('button[type="submit"]');
        submitButton.disabled = true;

        try {
            const result = await request('/api/staff/clinic-profile', {
                method: 'PUT',
                body: JSON.stringify({
                    name: clinicNameInput.value,
                    operational_hours: clinicHoursInput.value.trim(),
                }),
            });
            clinicHoursInput.value = result.clinic.operational_hours || '';
            notify(result.message, 'success');
        } catch (error) {
            notify(error.message, 'danger');
        } finally {
            submitButton.disabled = false;
        }
    });

    document.querySelector('#staff-logout').addEventListener('click', async () => {
        try {
            await request('/api/staff/auth/logout', { method: 'POST' });
            notify('Berhasil keluar.', 'success');
        } catch (error) {
            notify(`Sesi lokal diakhiri, tetapi server tidak mengonfirmasi logout: ${error.message}`, 'warning');
        } finally {
            window.clearInterval(refreshTimer);
            sessionStorage.removeItem(tokenKey);
            token = null;
            dashboard.classList.add('hidden');
            loginPanel.classList.remove('hidden');
        }
    });

    practiceToggle.addEventListener('click', async () => {
        const isOpen = practiceToggle.dataset.practiceOpen !== 'true';
        practiceToggle.disabled = true;
        try {
            const data = await request('/api/staff/practice/toggle', {
                method: 'POST',
                body: JSON.stringify({ is_open: isOpen }),
            });
            setPracticeStatus(data.practice_status.is_open);
            notify(data.practice_status.is_open ? 'Praktik berhasil dibuka.' : 'Praktik berhasil ditutup.', 'success');
        } catch (error) {
            notify(error.message, 'danger');
        } finally {
            practiceToggle.disabled = false;
        }
    });

    document.querySelector('#queue-next').addEventListener('click', async () => {
        try {
            const result = await request('/api/staff/queues/next', {
                method: 'POST',
                body: JSON.stringify({ date: queueDate.value }),
            });
            notify(result.message, 'success');
            try {
                await loadQueues();
            } catch (error) {
                notify(error.message, 'warning');
            }
        } catch (error) {
            notify(error.message, 'danger');
        }
    });

    queueDate.addEventListener('change', () => {
        loadQueues().catch((error) => notify(error.message, 'danger'));
    });
    queueSearch.addEventListener('input', () => {
        window.clearTimeout(queueSearch.debounce);
        queueSearch.debounce = window.setTimeout(() => {
            loadQueues().catch((error) => notify(error.message, 'danger'));
        }, 250);
    });

    if (token) {
        request('/api/staff/auth/me')
            .then((data) => showDashboard(data.user.name))
            .catch((error) => {
                sessionStorage.removeItem(tokenKey);
                token = null;
                loginPanel.classList.remove('hidden');
                notify(error.message || 'Sesi login berakhir. Silakan masuk kembali.', 'warning');
            });
    }
}

const patientRegistrationForm = document.querySelector('.patient-registration-form');

if (patientRegistrationForm) {
    const practiceStatusBanner = document.querySelector('#practice-status-banner');
    const practiceStatusTitle = document.querySelector('#practice-status-title');
    const practiceStatusDescription = document.querySelector('#practice-status-description');
    const operationalHoursDisplay = document.querySelector('[data-operational-hours]');
    const registrationFields = document.querySelector('#registration-fields');
    const registrationSubmit = patientRegistrationForm.querySelector('.registration-submit');

    const setPracticeOpen = (isOpen) => {
        patientRegistrationForm.dataset.practiceOpen = String(isOpen);
        registrationFields.disabled = !isOpen;
        registrationSubmit.disabled = !isOpen;
        practiceStatusBanner.classList.toggle('border-[#ECC8C2]/50', !isOpen);
        practiceStatusBanner.classList.toggle('bg-[#ECC8C2]/10', !isOpen);
        practiceStatusBanner.classList.toggle('border-[#8FB4E3]/40', isOpen);
        practiceStatusBanner.classList.toggle('bg-[#8FB4E3]/10', isOpen);

        if (isOpen) {
            practiceStatusTitle.textContent = 'Praktik sedang dibuka';
            practiceStatusDescription.textContent = 'Pendaftaran kunjungan dapat dilakukan.';
            return;
        }

        practiceStatusTitle.textContent = 'Pendaftaran saat ini sedang ditutup';
        practiceStatusDescription.textContent = 'Formulir dikunci oleh petugas klinik.';
    };

    setPracticeOpen(false);

    fetch('/api/public/landing-info')
        .then(async (response) => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Status praktik tidak dapat dimuat.');
            }
            return data;
        })
        .then((data) => {
            if (typeof data.practice_status?.is_open !== 'boolean') {
                throw new Error('Respons status praktik tidak valid.');
            }
            operationalHoursDisplay.textContent = data.clinic.operational_hours || 'Jam pelayanan belum diatur.';
            setPracticeOpen(data.practice_status.is_open);
        })
        .catch((error) => {
            practiceStatusTitle.textContent = 'Status praktik tidak dapat dimuat';
            practiceStatusDescription.textContent = 'Silakan muat ulang halaman atau hubungi petugas klinik.';
            console.error('Gagal memuat status praktik.', error);
        });

    patientRegistrationForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (patientRegistrationForm.dataset.practiceOpen !== 'true') {
            practiceStatusBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
            notify('Pendaftaran sedang ditutup.', 'warning', 'Coba kembali saat praktik klinik dibuka.');
            return;
        }

        if (notifyInvalidForm(patientRegistrationForm)) {
            return;
        }

        const formData = new FormData(patientRegistrationForm);
        const payload = Object.fromEntries(formData.entries());
        payload.age = Number(payload.age);

        registrationSubmit.disabled = true;
        notify('Pendaftaran sedang dikirim.', 'info');

        try {
            const response = await fetch('/api/public/queues/register', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(payload),
            });
            const data = await response.json();

            if (!response.ok) {
                const validationMessage = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : null;
                notify(validationMessage || data.message || 'Pendaftaran gagal diproses.', 'danger');

                if (response.status === 403) {
                    setPracticeOpen(false);
                }

                return;
            }

            const whatsappStatus = data.data?.whatsapp_status;
            const notificationDescription = whatsappStatus?.status === 'sent'
                ? `Nomor antrean Anda: ${data.data.queue_code}. Konfirmasi WhatsApp telah dikirim.`
                : `Nomor antrean Anda: ${data.data.queue_code}.`;
            notify(data.message, 'success', notificationDescription);
            patientRegistrationForm.reset();
        } catch (error) {
            notify(error.message || 'Pendaftaran tidak dapat dikirim. Periksa koneksi Anda lalu coba lagi.', 'danger');
            console.error('Gagal mengirim pendaftaran antrian.', error);
        } finally {
            registrationSubmit.disabled = patientRegistrationForm.dataset.practiceOpen !== 'true';
        }
    });
}

const queueDisplay = document.querySelector('[data-queue-display]');

if (queueDisplay) {
    const currentQueue = queueDisplay.querySelector('[data-current-queue]');
    const currentQueueHint = queueDisplay.querySelector('[data-current-queue-hint]');
    const waitingCount = queueDisplay.querySelector('[data-waiting-count]');
    const connectionStatus = queueDisplay.querySelector('[data-queue-connection]');
    const soundToggle = queueDisplay.querySelector('[data-queue-sound-toggle]');
    const soundStatus = queueDisplay.querySelector('[data-queue-sound-status]');
    const visitDate = queueDisplay.dataset.visitDate;
    const AudioContextClass = window.AudioContext;
    let audioContext;
    let isQueueSoundEnabled = false;

    const updateQueueSoundControls = () => {
        soundToggle.setAttribute('aria-pressed', String(isQueueSoundEnabled));
        soundToggle.textContent = isQueueSoundEnabled ? 'Matikan suara panggilan' : 'Aktifkan suara panggilan';
        soundStatus.textContent = isQueueSoundEnabled
            ? 'Suara panggilan aktif.'
            : 'Klik untuk mengaktifkan bunyi panggilan.';
    };

    const playQueueChime = async () => {
        if (!isQueueSoundEnabled || !audioContext) {
            return;
        }

        try {
            await audioContext.resume();
            [880, 1174, 1396].forEach((frequency, index) => {
                const startAt = audioContext.currentTime + index * 0.18;
                const oscillator = audioContext.createOscillator();
                const volume = audioContext.createGain();

                oscillator.type = 'sine';
                oscillator.frequency.value = frequency;
                volume.gain.setValueAtTime(0.0001, startAt);
                volume.gain.exponentialRampToValueAtTime(0.16, startAt + 0.02);
                volume.gain.exponentialRampToValueAtTime(0.0001, startAt + 0.16);
                oscillator.connect(volume);
                volume.connect(audioContext.destination);
                oscillator.start(startAt);
                oscillator.stop(startAt + 0.17);
            });
        } catch (error) {
            isQueueSoundEnabled = false;
            updateQueueSoundControls();
            soundStatus.textContent = 'Suara tidak dapat diputar. Periksa izin audio browser.';
            console.error('Gagal memutar bunyi panggilan antrean.', error);
        }
    };

    if (!AudioContextClass) {
        soundToggle.disabled = true;
        soundStatus.textContent = 'Browser ini tidak mendukung bunyi panggilan.';
    }

    soundToggle.addEventListener('click', async () => {
        if (!AudioContextClass) {
            return;
        }

        if (isQueueSoundEnabled) {
            isQueueSoundEnabled = false;
            updateQueueSoundControls();
            try {
                await audioContext.suspend();
            } catch (error) {
                soundStatus.textContent = 'Suara tidak dapat dimatikan.';
                console.error('Gagal menghentikan audio panggilan antrean.', error);
            }
            return;
        }

        try {
            audioContext = audioContext || new AudioContextClass();
            await audioContext.resume();
            isQueueSoundEnabled = true;
            updateQueueSoundControls();
            await playQueueChime();
        } catch (error) {
            soundStatus.textContent = 'Suara tidak dapat diaktifkan. Periksa izin audio browser.';
            console.error('Gagal mengaktifkan audio panggilan antrean.', error);
        }
    });

    const setCurrentQueue = (queueCode) => {
        const isQueueActive = Boolean(queueCode);
        currentQueue.textContent = queueCode || 'BELUM';
        currentQueueHint.textContent = isQueueActive
            ? 'Silakan menuju ruang pemeriksaan saat nomor Anda dipanggil.'
            : 'Belum ada pasien yang sedang dipanggil.';
    };

    const applyQueueSummary = (summary) => {
        if (summary.visit_date !== visitDate) {
            return;
        }

        if (Object.hasOwn(summary, 'current_serving_code')) {
            setCurrentQueue(summary.current_serving_code);
        }

        if (Object.hasOwn(summary, 'total_waiting')) {
            waitingCount.textContent = String(summary.total_waiting);
        }
    };

    fetch('/api/public/landing-info')
        .then(async (response) => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Informasi antrean tidak dapat dimuat.');
            }
            return data;
        })
        .then((data) => {
            if (data.practice_status?.session_date !== visitDate || !data.queue_summary) {
                throw new Error('Informasi antrean yang diterima tidak valid.');
            }

            setCurrentQueue(data.queue_summary.current_serving_code);
            waitingCount.textContent = String(data.queue_summary.total_waiting_today);
        })
        .catch((error) => {
            connectionStatus.textContent = 'Informasi awal antrean gagal dimuat.';
            console.error('Gagal memuat informasi awal antrean.', error);
        });

    const queueEvents = new EventSource('/api/public/events');
    let reconnectTimeout;

    queueEvents.addEventListener('queue:called', (event) => {
        const data = JSON.parse(event.data);
        if (data.visit_date === visitDate) {
            setCurrentQueue(data.queue_code);
            void playQueueChime();
        }
    });

    queueEvents.addEventListener('queue:updated', (event) => {
        applyQueueSummary(JSON.parse(event.data));
    });

    queueEvents.onopen = () => {
        window.clearTimeout(reconnectTimeout);
        connectionStatus.textContent = 'Terhubung - pembaruan antrean aktif.';
    };

    queueEvents.onerror = () => {
        window.clearTimeout(reconnectTimeout);
        reconnectTimeout = window.setTimeout(() => {
            if (queueEvents.readyState === EventSource.CONNECTING) {
                connectionStatus.textContent = 'Koneksi terputus, mencoba terhubung kembali...';
            }
        }, 5000);
    };

    window.addEventListener('beforeunload', () => {
        window.clearTimeout(reconnectTimeout);
        queueEvents.close();
    }, { once: true });
}
