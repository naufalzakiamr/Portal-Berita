{{-- Dark Mode Toggle Component --}}
<button 
    type="button" 
    class="theme-toggle" 
    id="theme-toggle"
    aria-label="Toggle dark mode"
    title="Toggle between light and dark mode"
    data-tooltip="Toggle theme"
>
    {{-- Sun Icon (Light Mode) --}}
    <svg class="sun-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
    </svg>
    
    {{-- Moon Icon (Dark Mode) --}}
    <svg class="moon-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
    </svg>
</button>

{{-- Tooltip for better UX --}}
<div id="theme-tooltip" class="hidden absolute z-50 px-2 py-1 text-xs font-medium text-white bg-gray-900 rounded-lg shadow-sm tooltip dark:bg-gray-700" role="tooltip">
    <span id="tooltip-text">Switch to dark mode</span>
    <div class="tooltip-arrow" data-popper-arrow></div>
</div>