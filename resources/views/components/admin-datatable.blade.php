@props(['title' => 'Data Table', 'id' => null])

<div class="dt-system-wrapper">
    <div class="dt-card">
        @if($title)
            <div class="dt-card-header">
                <h3 class="dt-card-title">{{ $title }}</h3>
            </div>
        @endif
        
        <table {{ $attributes->merge([
            'id' => $id ?? 'dt-' . \Illuminate\Support\Str::random(8),
            'class' => 'dt-main-table'
        ]) }}>
            {{ $slot }}
        </table>
    </div>
</div>

@pushOnce('styles')
<style>
    :root {
        --dt-primary: #4f46e5;
        --dt-border: #e2e8f0;
        --dt-text-main: #1e293b;
        --dt-text-muted: #64748b;
    }

    .dt-system-wrapper { padding: 1rem; font-family: 'Inter', system-ui, sans-serif; }

    .dt-card {
        background: #ffffff;
        border: 1px solid var(--dt-border);
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .dt-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--dt-border);
        background: #fff;
    }

    .dt-card-title { font-size: 1.1rem; font-weight: 600; color: var(--dt-text-main); margin: 0; }

    /* Fix for DataTables Wrapper Layout */
    .dt-custom-header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 1rem 1.5rem !important;
        background: #fff;
        border-bottom: 1px solid var(--dt-border);
    }

    .dt-table-container {
        width: 100%;
        overflow-x: auto;
    }

    table.dt-main-table {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: collapse !important;
    }

    .dt-main-table thead th {
        background: #f8fafc;
        color: var(--dt-text-muted);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.75rem 1.5rem !important;
        border-bottom: 1px solid var(--dt-border) !important;
    }

    .dt-main-table tbody td {
        padding: 1rem 1.5rem !important;
        font-size: 0.875rem;
        border-bottom: 1px solid #f1f5f9;
        color: var(--dt-text-main);
    }

    /* Input & Search Styling */
    .dataTables_filter label { display: flex; align-items: center; margin: 0; }
    .dataTables_filter input {
        border: 1px solid var(--dt-border) !important;
        border-radius: 0.5rem !important;
        padding: 0.5rem 0.75rem !important;
        margin-left: 0.5rem !important;
        width: 250px !important;
        outline: none;
    }

    .dataTables_length select {
        border: 1px solid var(--dt-border) !important;
        border-radius: 0.4rem !important;
        padding: 0.3rem 2rem 0.3rem 0.5rem !important;
        margin: 0 0.5rem !important;
    }

    /* Footer & Pagination */
    .dt-custom-footer {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 1rem 1.5rem !important;
        background: #f8fafc;
        border-top: 1px solid var(--dt-border);
    }

    .dataTables_paginate { display: flex !important; gap: 5px; }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid var(--dt-border) !important;
        background: #fff !important;
        border-radius: 0.375rem !important;
        padding: 0.4rem 0.8rem !important;
        cursor: pointer !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--dt-primary) !important;
        color: #fff !important;
        border-color: var(--dt-primary) !important;
    }

    @media (max-width: 640px) {
        .dt-custom-header { flex-direction: column; gap: 1rem; align-items: flex-start !important; }
        .dataTables_filter input { width: 100% !important; margin-left: 0 !important; }
    }
</style>
@endpushOnce

@pushOnce('scripts')
<script>
    function initDataTable() {
        // Target tables that haven't been initialized
        jQuery('table.dt-main-table[id]:not(.dataTableInitialized)').each(function() {
            const $table = jQuery(this);
            const columns = $table.data('columns');
            const ajaxUrl = $table.data('url');

            $table.DataTable({
                processing: true,
                serverSide: !!ajaxUrl, // Automatically switch to serverSide if URL exists
                responsive: true,
                ajax: ajaxUrl || null,
                columns: columns || null,
                /* DOM Structure Explained:
                   <"dt-custom-header" l f > -> Div with class dt-custom-header containing Length and Filter
                   <"dt-table-container" t > -> Div wrapping the Table
                   <"dt-custom-footer" i p > -> Div with class dt-custom-footer containing Info and Pagination
                */
                dom: '<"dt-custom-header"l f><"dt-table-container"t><"dt-custom-footer"i p>',
                language: {
                    search: "",
                    searchPlaceholder: "Search records...",
                    lengthMenu: "Show _MENU_",
                    paginate: {
                        previous: "Prev",
                        next: "Next"
                    }
                },
                // Ensure standard DataTables classes don't override our flex layout
                drawCallback: function() {
                    jQuery('.dataTables_paginate > a').addClass('paginate_button');
                }
            });

            $table.addClass('dataTableInitialized');
        });
    }

    // Initialize on load
    jQuery(document).ready(initDataTable);

    // Support for Livewire navigation (v2 and v3)
    document.addEventListener("livewire:load", initDataTable);
    document.addEventListener("livewire:navigated", initDataTable);
    
    // For manual Livewire updates
    window.addEventListener('init-datatable', initDataTable);
</script>
@endpushOnce