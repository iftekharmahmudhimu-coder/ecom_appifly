@props(['title' => 'Data Table', 'id' => null])

<div class="datatable-shell bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table {{ $attributes->merge([
            'id' => $id,
            'class' => 'w-full datatable admin-datatable'
        ]) }}>
            {{ $slot }}
            <tbody class="bg-white"></tbody>
        </table>
    </div>
</div>

@pushOnce('styles')
    <style>
        .datatable-shell {
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        }

        .admin-datatable {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        .admin-datatable thead th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .admin-datatable tbody td {
            font-size: 0.9rem;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .admin-datatable tbody tr:hover td {
            background-color: #f8fafc;
        }

        .dataTables_wrapper {
            padding: 1rem;
        }

        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 0.85rem;
        }

        .dataTables_wrapper .table-toolbar .dataTables_length {
            margin-right: auto;
        }

        .dataTables_wrapper .table-toolbar .dataTables_filter {
            margin-left: auto;
            text-align: right;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            margin-left: 0.35rem;
        }

        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #cbd5e1;
            border-radius: 0.7rem;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.86rem;
            padding: 0.45rem 0.7rem;
            min-height: 2.2rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 240px;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }

        .dataTables_wrapper .dataTables_info {
            font-size: 0.8rem;
            color: #64748b;
            padding-top: 0.9rem;
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: 0.65rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.65rem;
            padding: 0.35rem 0.65rem;
            margin: 0 2px;
            background: #fff !important;
            color: #334155 !important;
            transition: all .15s ease;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            border-color: #94a3b8 !important;
            background: #f8fafc !important;
            color: #0f172a !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            border-color: #0284c7 !important;
            background: #0284c7 !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.5;
            cursor: not-allowed;
            background: #fff !important;
            color: #94a3b8 !important;
            border-color: #e2e8f0 !important;
        }

        .dataTables_wrapper .dataTables_processing {
            border: 1px solid #cbd5e1;
            border-radius: 0.75rem;
            background: #fff;
            color: #0f172a;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }

        .dataTables_wrapper .table-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .dataTables_wrapper .table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            border-top: 1px solid #e2e8f0;
            margin-top: 0.5rem;
            padding-top: 0.75rem;
        }

        @media (max-width: 768px) {
            .dataTables_wrapper {
                padding: 0.75rem;
            }

            .dataTables_wrapper .table-toolbar .dataTables_filter,
            .dataTables_wrapper .table-toolbar .dataTables_length {
                margin-left: 0;
                margin-right: 0;
            }

            .dataTables_wrapper .dataTables_filter label,
            .dataTables_wrapper .dataTables_length label {
                width: 100%;
                justify-content: space-between;
            }

            .dataTables_wrapper .dataTables_filter input {
                min-width: 0;
                width: 100%;
            }

            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: left;
            }
        }
    </style>
@endpushOnce

@pushOnce('scripts')
    <script>
    function initializeDataTablesComponent() {
        if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
            setTimeout(initializeDataTablesComponent, 100);
            return;
        }

        const $ = jQuery;

        document.querySelectorAll('table.datatable[id]').forEach(function (tableEl) {
            const $table = $(tableEl);
            const tableId = tableEl.id;

            if ($table.hasClass('dataTableInitialized') || $.fn.DataTable.isDataTable($table)) {
                return;
            }

            const ajaxUrl = $table.data('url') || $table.data('ajax-url');
            if (!ajaxUrl) {
                return;
            }

            const isServerSide = $table.data('server-side') !== false;
            let columnDefs = $table.data('columns');
            let orderBy = $table.data('order') || [[0, 'desc']];
            const pageLength = $table.data('page-length') || 10;

            if (typeof columnDefs === 'string') {
                try {
                    columnDefs = JSON.parse(columnDefs);
                } catch (e) {
                    columnDefs = [];
                }
            }

            if (typeof orderBy === 'string') {
                try {
                    orderBy = JSON.parse(orderBy);
                } catch (e) {
                    orderBy = [[0, 'desc']];
                }
            }

            $table.DataTable({
                processing: true,
                serverSide: isServerSide,
                responsive: true,
                autoWidth: false,
                deferRender: true,
                ajax: {
                    url: ajaxUrl,
                    type: 'GET',
                    error: function () {
                        console.error('Failed to load DataTable data for #' + tableId);
                    }
                },
                columns: columnDefs || [],
                order: orderBy,
                pageLength: pageLength,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                dom: "<'table-toolbar mb-3'lf>" +
                     "<'overflow-x-auto'tr>" +
                     "<'table-footer mt-3'ip>",
                language: {
                    search: 'Search:',
                    searchPlaceholder: 'Type to filter records',
                    lengthMenu: 'Show _MENU_ entries',
                    processing: '<span class="inline-flex items-center gap-2"><span class="inline-block w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>Loading...</span>',
                    emptyTable: 'No records available',
                    zeroRecords: 'No matching records found',
                    info: 'Showing _START_ to _END_ of _TOTAL_',
                    infoEmpty: 'Showing 0 to 0 of 0',
                    paginate: {
                        previous: 'Prev',
                        next: 'Next'
                    }
                },
                drawCallback: function () {
                    const wrapper = $table.closest('.dataTables_wrapper');
                    wrapper.find('.dataTables_filter input').addClass('dt-filter-input');
                    wrapper.find('.dataTables_length select').addClass('dt-length-select');
                }
            });

            $table.addClass('dataTableInitialized');

            const wrapper = $table.closest('.dataTables_wrapper');
            wrapper.attr('data-table-id', tableId);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeDataTablesComponent);
    } else {
        initializeDataTablesComponent();
    }

    if (typeof jQuery !== 'undefined') {
        jQuery(function () {
            setTimeout(initializeDataTablesComponent, 20);
        });
    }
    </script>
@endpushOnce
