import './bootstrap';

// Import fonts
import '@fontsource/figtree/400.css';
import '@fontsource/figtree/500.css';
import '@fontsource/figtree/600.css';

// Import jQuery
import $ from 'jquery';
window.$ = $;
window.jQuery = $;

// Import DataTables JS and CSS - must be after jQuery is set globally
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';
import 'datatables.net-responsive-dt';
import 'datatables.net-responsive-dt/css/responsive.dataTables.css';

// Make DataTable available globally
window.DataTable = DataTable;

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
                });
                table.classList.add('initialized');
            } catch (e) {
                console.error('DataTable initialization error:', e);
            }
        }
    });
}

export { Alpine, $, createIcons, initializeDataTables };
