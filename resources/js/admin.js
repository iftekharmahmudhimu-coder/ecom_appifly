// Admin Panel Initialization
import Alpine from 'alpinejs';
import { createIcons } from 'lucide';

// Sidebar toggle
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
