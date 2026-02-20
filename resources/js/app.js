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
import { createIcons, icons } from 'lucide';
window.lucide = { createIcons, icons };

// Initialize admin panel
document.addEventListener('DOMContentLoaded', () => {
    const renderIcons = (root = document) => {
        createIcons({ icons, root });
    };

    // Initial icon render
    renderIcons();

    // Watch for new icon placeholders only (prevents recursive re-render loops)
    const observer = new MutationObserver((mutations) => {
        let shouldRender = false;

        for (const mutation of mutations) {
            for (const node of mutation.addedNodes) {
                if (!(node instanceof Element)) {
                    continue;
                }

                if (node.matches('i[data-lucide]') || node.querySelector('i[data-lucide]')) {
                    shouldRender = true;
                    break;
                }
            }

            if (shouldRender) {
                break;
            }
        }

        if (shouldRender) {
            renderIcons();
        }
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
    });
});
export { Alpine, createIcons, icons };
