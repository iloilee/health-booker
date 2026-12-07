<script>
(function () {
    var THEME_KEY = 'hb_theme';
    var LANG_KEY = 'hb_lang';

    function getSavedTheme() {
        try {
            return localStorage.getItem(THEME_KEY) === 'light' ? 'light' : 'dark';
        } catch (e) {
            return 'dark';
        }
    }

    function getSavedLang() {
        try {
            return localStorage.getItem(LANG_KEY) === 'en' ? 'en' : 'vi';
        } catch (e) {
            return 'vi';
        }
    }

    function applyTheme(theme) {
        var isDark = theme === 'dark';
        var root = document.documentElement;
        root.classList.toggle('dark', isDark);
        root.classList.toggle('light', !isDark);
        root.style.colorScheme = theme;
        var meta = document.querySelector('meta[name="theme-color"]');
        if (meta) {
            meta.setAttribute('content', isDark ? '#101922' : '#137fec');
        }
        return theme;
    }

    function applyLang(lang) {
        var normalized = lang === 'en' ? 'en' : 'vi';
        document.documentElement.lang = normalized;
        window.hbLang = normalized;
        return normalized;
    }

    function syncThemeButtons() {
        var isDark = document.documentElement.classList.contains('dark');
        var lang = window.hbLang === 'en' ? 'en' : 'vi';
        var label = lang === 'en'
            ? (isDark ? 'Switch to Light mode' : 'Switch to Dark mode')
            : (isDark ? 'Chuyển sang giao diện Sáng' : 'Chuyển sang giao diện Tối');
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            var icon = btn.querySelector('[data-theme-icon]');
            if (icon) {
                icon.textContent = isDark ? 'light_mode' : 'dark_mode';
            }
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', label);
            btn.setAttribute('aria-label', label);
        });
    }

    function syncPasswordToggles() {
        var lang = window.hbLang === 'en' ? 'en' : 'vi';
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            var targetId = btn.getAttribute('data-target');
            var input = targetId ? document.getElementById(targetId) : null;
            var isVisible = input ? input.type === 'text' : btn.getAttribute('aria-pressed') === 'true';
            var label = lang === 'en'
                ? (isVisible ? 'Hide password' : 'Show password')
                : (isVisible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            btn.setAttribute('aria-pressed', isVisible ? 'true' : 'false');
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
        });
    }

    function syncLangUI() {
        var lang = window.hbLang === 'en' ? 'en' : 'vi';
        var toggleLabel = lang === 'en'
            ? 'Switch language to Vietnamese'
            : 'Chuyển ngôn ngữ sang Tiếng Anh';

        document.querySelectorAll('[data-lang-toggle]').forEach(function (btn) {
            var span = btn.querySelector('[data-lang-label]');
            if (span) {
                span.textContent = lang.toUpperCase();
            }
            btn.setAttribute('aria-pressed', lang === 'en' ? 'true' : 'false');
            btn.setAttribute('aria-label', toggleLabel);
            btn.setAttribute('title', toggleLabel);
        });

        document.querySelectorAll('[data-i18n-vi][data-i18n-en]').forEach(function (el) {
            el.textContent = lang === 'en' ? el.getAttribute('data-i18n-en') : el.getAttribute('data-i18n-vi');
        });

        document.querySelectorAll('[data-i18n-aria-vi][data-i18n-aria-en]').forEach(function (el) {
            var text = lang === 'en' ? el.getAttribute('data-i18n-aria-en') : el.getAttribute('data-i18n-aria-vi');
            el.setAttribute('aria-label', text);
            el.setAttribute('title', text);
        });

        syncThemeButtons();
        syncPasswordToggles();
    }

    window.hbSyncThemeButtons = syncThemeButtons;
    window.hbGetLang = function () {
        return window.hbLang === 'en' ? 'en' : 'vi';
    };
    window.hbSetLang = function (lang) {
        var next = applyLang(lang);
        try {
            localStorage.setItem(LANG_KEY, next);
        } catch (e) {}
        syncLangUI();
        window.dispatchEvent(new CustomEvent('hb:langchange', { detail: { lang: next } }));
        return next;
    };
    window.hbToggleLang = function () {
        return window.hbSetLang(window.hbGetLang() === 'vi' ? 'en' : 'vi');
    };
    window.hbSyncLangUI = syncLangUI;

    window.hbToggleTheme = function () {
        var next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
        try {
            localStorage.setItem(THEME_KEY, next);
        } catch (e) {}
        applyTheme(next);
        syncThemeButtons();
    };

    window.hbTogglePassword = function (btn) {
        var targetId = btn && btn.getAttribute('data-target');
        var input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;
        var icon = btn.querySelector('[data-eye-icon]');
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        if (icon) {
            icon.textContent = show ? 'visibility' : 'visibility_off';
        }
        syncPasswordToggles();
    };

    applyTheme(getSavedTheme());
    applyLang(getSavedLang());

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncLangUI);
    } else {
        syncLangUI();
    }
})();
</script>
