@props([
    'title' => null,
    'id' => null,
    'columns' => null,
    'url' => null,
    'export' => false,
    'order' => 'desc',
    'searching' => true,
    'paging' => true,
    'serverSide' => null,
])

@php
    $tableId = $id ?? ('dt-' . \Illuminate\Support\Str::random(8));
@endphp

<div class="dt-system-wrapper">
    <div class="dt-card">
        @if($title)
            <div class="dt-card-header">
                <h3 class="dt-card-title">{{ $title }}</h3>
            </div>
        @endif

        <div class="dt-table-container">
            <table {{ $attributes->merge([
                'id' => $tableId,
                'class' => 'dt-main-table table table-hover'
            ]) }}>
                {{ $slot }}
            </table>
        </div>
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

    .dt-system-wrapper { padding: 0; }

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

    .dt-card-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dt-text-main);
        margin: 0;
    }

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

    .dataTables_filter label {
        display: flex;
        align-items: center;
        margin: 0;
    }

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

    .dt-custom-footer {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 1rem 1.5rem !important;
        background: #f8fafc;
        border-top: 1px solid var(--dt-border);
    }

    .dataTables_paginate {
        display: flex !important;
        gap: 5px;
    }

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
        .dt-custom-header {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start !important;
        }

        .dataTables_filter input {
            width: 100% !important;
            margin-left: 0 !important;
        }
    }
</style>
@endpushOnce

@pushOnce('scripts')
<script>
    function parseDataTableValue(value, fallback) {
        if (typeof value === 'undefined' || value === null || value === '') {
            return fallback;
        }

        if (typeof value !== 'string') {
            return value;
        }

        const trimmed = value.trim();
        if (trimmed === '') {
            return fallback;
        }

        try {
            return JSON.parse(trimmed);
        } catch (e) {
            return value;
        }
    }

    function initDataTable() {
        jQuery('table.dt-main-table[id]:not(.dataTableInitialized)').each(function() {
            const $table = jQuery(this);
            const ajaxUrl = $table.data('url') || null;
            const columnsRaw = $table.data('columns') ?? $table.attr('data-columns');
            const orderRaw = $table.data('order') ?? $table.attr('data-order');
            const serverSideRaw = $table.attr('data-server-side');
            const searchingRaw = $table.attr('data-searching');
            const pagingRaw = $table.attr('data-paging');

            let parsedColumns = parseDataTableValue(columnsRaw, null);
            let parsedOrder = parseDataTableValue(orderRaw, [[0, 'desc']]);

            if (!Array.isArray(parsedColumns)) {
                parsedColumns = null;
            }

            if (!Array.isArray(parsedOrder)) {
                parsedOrder = [[0, 'desc']];
            }

            const serverSide = serverSideRaw !== undefined
                ? String(serverSideRaw).toLowerCase() === 'true'
                : !!ajaxUrl;

            const searching = searchingRaw !== undefined
                ? String(searchingRaw).toLowerCase() === 'true'
                : true;

            const paging = pagingRaw !== undefined
                ? String(pagingRaw).toLowerCase() === 'true'
                : true;

            $table.DataTable({
                processing: true,
                serverSide: serverSide,
                responsive: true,
                ajax: ajaxUrl || null,
                columns: parsedColumns,
                order: parsedOrder,
                searching: searching,
                paging: paging,
                searchDelay: 300,
                dom: '<"dt-custom-header"l f><"dt-table-container"t><"dt-custom-footer"i p>',
                language: {
                    search: '',
                    searchPlaceholder: 'Search records...',
                    lengthMenu: 'Show _MENU_',
                    paginate: {
                        previous: 'Prev',
                        next: 'Next'
                    }
                },
                drawCallback: function() {
                    jQuery('.dataTables_paginate > a').addClass('paginate_button');
                },
                initComplete: function() {
                    const tableApi = this.api();
                    const $searchInput = $table
                        .closest('.dataTables_wrapper')
                        .find('div.dataTables_filter input');

                    $searchInput.off('.dtsearch').on('input.dtsearch keyup.dtsearch', function(e) {
                        const value = this.value || '';
                        tableApi.search(value).draw();
                    });
                }
            });

            $table.addClass('dataTableInitialized');
        });
    }

    jQuery(document).ready(initDataTable);
    document.addEventListener('livewire:load', initDataTable);
    document.addEventListener('livewire:navigated', initDataTable);
    window.addEventListener('init-datatable', initDataTable);
</script>
@endpushOnce
