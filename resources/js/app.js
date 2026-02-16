import './bootstrap';

// Import fonts
import '@fontsource/figtree/400.css';
import '@fontsource/figtree/500.css';
import '@fontsource/figtree/600.css';

// Import Alpine.js
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// Import Lucide icons
import { createIcons } from 'lucide';
window.lucide = { createIcons };

// Initialize admin panel
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Lucide icons
    createIcons();

    // Watch for new content
    const observer = new MutationObserver(() => {
        createIcons();
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
    });
});
export { Alpine, createIcons };
