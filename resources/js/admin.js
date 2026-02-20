// Admin Panel Initialization
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

// Sidebar toggle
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

    // Initialize DataTables
    initializeDataTables();
});

function initializeDataTables() {
    // Auto-initialize all tables with id starting with 'table-'
    const tables = document.querySelectorAll('table[id^="table-"], table.datatable');
    tables.forEach((table) => {
        if (!table.classList.contains('initialized')) {
            try {
                $(table).DataTable({
                    responsive: true,
                    language: {
                        search: '_INPUT_',
                        searchPlaceholder: 'Search...',
                    },
                    dom: 'Bfrtip',
                });
                table.classList.add('initialized');
            } catch (e) {
                console.error('DataTable initialization error:', e);
            }
        }
    });
}

export { initializeDataTables };
