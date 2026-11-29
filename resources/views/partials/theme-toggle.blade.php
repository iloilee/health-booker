<button
    type="button"
    data-theme-toggle
    onclick="window.hbToggleTheme()"
    aria-label="Chuyển đổi giao diện Sáng/Tối"
    title="Chuyển đổi giao diện Sáng/Tối"
    class="{{ $class ?? 'flex items-center justify-center min-h-[40px] min-w-[40px] rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-amber-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer shrink-0' }}"
>
    <span data-theme-icon class="material-symbols-outlined !text-[20px]">light_mode</span>
</button>
