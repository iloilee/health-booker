<script>
(function () {
    var THEME_KEY = 'hb_theme';
    function getSavedTheme() {
        try {
            return localStorage.getItem(THEME_KEY) === 'light' ? 'light' : 'dark';
        } catch (e) {
            return 'dark';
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
    function syncThemeButtons() {
        var isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            var icon = btn.querySelector('[data-theme-icon]');
            var label = isDark ? 'Chuyển sang giao diện Sáng' : 'Chuyển sang giao diện Tối';
            if (icon) {
                icon.textContent = isDark ? 'light_mode' : 'dark_mode';
            }
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', label);
            btn.setAttribute('aria-label', label);
        });
    }
    window.hbSyncThemeButtons = syncThemeButtons;
    window.hbToggleTheme = function () {
        var next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
        try {
            localStorage.setItem(THEME_KEY, next);
        } catch (e) {}
        applyTheme(next);
        syncThemeButtons();
    };
    applyTheme(getSavedTheme());
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncThemeButtons);
    } else {
        syncThemeButtons();
    }
})();
</script>
