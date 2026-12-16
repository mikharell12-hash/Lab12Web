(function () {
    'use strict';

    var root = document.documentElement;
    var appFrame = document.querySelector('[data-app-frame]');
    var themeToggle = document.getElementById('themeToggle');
    var collapseToggle = document.getElementById('sidebarCollapseToggle');
    var mobileToggle = document.getElementById('mobileMenuToggle');
    var mobileClose = document.getElementById('mobileMenuClose');
    var sidebar = document.getElementById('sidebarNav');
    var backdrop = document.getElementById('sidebarBackdrop');

    function syncThemeButton() {
        if (!themeToggle) {
            return;
        }
        var isDark = root.getAttribute('data-theme') === 'dark';
        themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        themeToggle.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
    }

    syncThemeButton();

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try {
                localStorage.setItem('lab10_theme', next);
            } catch (err) {}
            syncThemeButton();
        });
    }

    if (collapseToggle && appFrame) {
        try {
            if (localStorage.getItem('lab10_sidebar_collapsed') === '1') {
                appFrame.classList.add('is-collapsed');
                collapseToggle.setAttribute('aria-expanded', 'false');
                collapseToggle.textContent = 'Lebarkan Menu';
            }
        } catch (err) {}

        collapseToggle.addEventListener('click', function () {
            var collapsed = appFrame.classList.toggle('is-collapsed');
            collapseToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            collapseToggle.textContent = collapsed ? 'Lebarkan Menu' : 'Ringkas Menu';
            try {
                localStorage.setItem('lab10_sidebar_collapsed', collapsed ? '1' : '0');
            } catch (err) {}
        });
    }

    function openMobileMenu() {
        if (!sidebar || !backdrop || !mobileToggle) {
            return;
        }
        sidebar.classList.add('is-open');
        backdrop.hidden = false;
        mobileToggle.setAttribute('aria-expanded', 'true');
        if (mobileClose) {
            mobileClose.focus();
        }
    }

    function closeMobileMenu(restoreFocus) {
        if (!sidebar || !backdrop || !mobileToggle) {
            return;
        }
        if (!sidebar.classList.contains('is-open')) {
            return;
        }
        sidebar.classList.remove('is-open');
        backdrop.hidden = true;
        mobileToggle.setAttribute('aria-expanded', 'false');
        if (restoreFocus) {
            mobileToggle.focus();
        }
    }

    if (mobileToggle) {
        mobileToggle.addEventListener('click', function () {
            if (sidebar && sidebar.classList.contains('is-open')) {
                closeMobileMenu(true);
            } else {
                openMobileMenu();
            }
        });
    }

    if (mobileClose) {
        mobileClose.addEventListener('click', function () {
            closeMobileMenu(true);
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            closeMobileMenu(true);
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMobileMenu(true);
        }
    });

    // Accessible confirmation dialog for destructive POST actions.
    var confirmDialog = document.getElementById('confirmDialog');
    var confirmDesc = document.getElementById('confirmDialogDesc');
    var confirmCancelBtn = document.getElementById('confirmCancelBtn');
    var confirmOkBtn = document.getElementById('confirmOkBtn');
    var pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.confirmed === '1') {
                return;
            }
            event.preventDefault();
            var message = form.getAttribute('data-confirm') || 'Lanjutkan penghapusan data ini?';
            if (confirmDialog && typeof confirmDialog.showModal === 'function') {
                pendingForm = form;
                if (confirmDesc) {
                    confirmDesc.textContent = message;
                }
                confirmDialog.showModal();
            } else if (window.confirm(message)) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });

    if (confirmCancelBtn && confirmDialog) {
        confirmCancelBtn.addEventListener('click', function () {
            pendingForm = null;
            confirmDialog.close();
        });
    }

    if (confirmOkBtn && confirmDialog) {
        confirmOkBtn.addEventListener('click', function () {
            if (pendingForm) {
                var target = pendingForm;
                pendingForm = null;
                confirmDialog.close();
                target.dataset.confirmed = '1';
                target.submit();
            }
        });
    }

    // Show non-blocking loading feedback when submitting forms.
    document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
        form.addEventListener('submit', function () {
            var note = form.querySelector('.form-loading-note');
            if (note) {
                note.hidden = false;
            }
        });
    });
})();
