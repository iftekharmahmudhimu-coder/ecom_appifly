@props(['title' => 'Data Table', 'id' => null])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table {{ $attributes->merge([
            'id' => $id,
            'class' => 'min-w-full divide-y divide-gray-200 datatable'
        ]) }}>
            {{ $slot }}
            <tbody class="divide-y divide-gray-200"></tbody>
        </table>
    </div>
</div>

@pushOnce('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
@endpushOnce

@pushOnce('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
    jQuery(function($) {
        // Auto-initialize all DataTables with class 'datatable' that have an id
        const tables = document.querySelectorAll('table.datatable[id]');
        console.log('Found ' + tables.length + ' datatable(s) to initialize');
        
        tables.forEach(function(tableEl) {
            const tableId = tableEl.id;
            const $table = $(tableEl);
            
            // Skip if already initialized
            if ($table.hasClass('dataTableInitialized')) {
                return;
            }
            
            // Check if data attributes are present for ajax configuration
            const ajaxUrl = $table.data('url') || $table.data('ajax-url');
            
            if (ajaxUrl) {
                console.log('Initializing DataTable: ' + tableId + ' with URL: ' + ajaxUrl);
                
                const columnDefs = $table.data('columns');
                const orderBy = $table.data('order') || [[0, 'desc']];
                const pageLength = $table.data('page-length') || 10;
                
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
    });
    </script>
@endpushOnce
