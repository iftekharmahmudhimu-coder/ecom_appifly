@props(['title' => 'Data Table', 'id' => null])

<div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
    <!-- Header -->
    {{-- <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
        <h3 class="text-lg font-bold text-gray-900">{{ $title }}</h3>
    </div> --}}

    <!-- Table -->
    <div class="overflow-x-auto">
        <table {{ $attributes->merge([
            'id' => $id,
            'class' => 'w-full divide-y divide-gray-200 datatable'
        ]) }}>
            {{ $slot }}
            <tbody class="bg-white divide-y divide-gray-200"></tbody>
        </table>
    </div>
</div>

@pushOnce('styles')
    <style>
        /* Override DataTables default styling with our custom design */
        .datatable {
            width: 100% !important;
        }

        .dataTables_wrapper {
            margin-bottom: 1rem;
        }

        /* Pagination buttons styling */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            cursor: pointer;
            color: #374151;
            background-color: white;
            transition: all 0.2s;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #f3f4f6;
            border-color: #9ca3af;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #7c3aed;
            color: white;
            border-color: #7c3aed;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Search and length */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            ring: 2px;
            ring-color: #7c3aed;
        }

        /* Info text */
        .dataTables_wrapper .dataTables_info {
            color: #6b7280;
            font-size: 0.875rem;
            padding-top: 1rem;
        }
    </style>
@endpushOnce

@pushOnce('scripts')
    <script>
    // Initialize DataTables with retry logic to ensure jQuery and DataTables are loaded
    function initializeDataTablesComponent() {
        if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
            console.warn('jQuery or DataTables not yet loaded, retrying in 100ms');
            setTimeout(initializeDataTablesComponent, 100);
            return;
        }

        const $ = jQuery;
        const tables = document.querySelectorAll('table.datatable[id]');
        console.log('Found ' + tables.length + ' datatable(s) to initialize');

        tables.forEach(function(tableEl) {
            const tableId = tableEl.id;
            const $table = $(tableEl);

            // Skip if already initialized
            if ($table.hasClass('dataTableInitialized') || $table.hasClass('initialized')) {
                console.log('DataTable ' + tableId + ' already initialized, skipping');
                return;
            }

            // Check if data attributes are present for ajax configuration
            const ajaxUrl = $table.data('url') || $table.data('ajax-url');

            if (ajaxUrl) {
                console.log('Initializing DataTable: ' + tableId + ' with URL: ' + ajaxUrl);

                let columnDefs = $table.data('columns');
                let orderBy = $table.data('order') || [[0, 'desc']];
                const pageLength = $table.data('page-length') || 10;

                // Parse columns if it's a string (from HTML attributes)
                if (typeof columnDefs === 'string') {
                    try {
                        columnDefs = JSON.parse(columnDefs);
                    } catch (e) {
                        console.error('Failed to parse columns JSON:', e);
                        columnDefs = [];
                    }
                }

                // Parse order if it's a string (from HTML attributes)
                if (typeof orderBy === 'string') {
                    try {
                        orderBy = JSON.parse(orderBy);
                    } catch (e) {
                        console.error('Failed to parse order JSON:', e);
                        orderBy = [[0, 'desc']];
                    }
                }

                try {
                    $table.DataTable({
                        processing: true,
                        serverSide: true,
                        responsive: true,
                        ajax: {
                            url: ajaxUrl,
                            type: 'GET',
                            error: function(xhr, status, error) {
                                console.error('DataTable AJAX Error for ' + tableId + ':', status, error, xhr.responseText);
                            }
                        },
                        columns: columnDefs || [],
                        order: orderBy,
                        pageLength: pageLength,
                        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                        language: {
                            processing: '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...',
                            emptyTable: 'No data available in table',
                            zeroRecords: 'No matching records found',
                            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                            infoEmpty: 'Showing 0 to 0 of 0 entries'
                        },
                        drawCallback: function() {
                            console.log('DataTable ' + tableId + ' draw complete');
                        }
                    });

                    $table.addClass('dataTableInitialized');
                    console.log('DataTable ' + tableId + ' initialized successfully');
                } catch (e) {
                    console.error('Error initializing DataTable ' + tableId + ':', e);
                }
            }
        });
    }

    // Try initializing immediately and also on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeDataTablesComponent);
    } else {
        initializeDataTablesComponent();
    }

    // Also use jQuery ready as fallback
    if (typeof jQuery !== 'undefined') {
        jQuery(function() {
            // Give a small delay to ensure DOM is fully ready
            setTimeout(initializeDataTablesComponent, 50);
        });
    }
    </script>
@endpushOnce
