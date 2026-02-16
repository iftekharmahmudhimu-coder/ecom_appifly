@props(['title' => 'Data Table', 'id' => null])

<div class="datatable-shell overflow-hidden">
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
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 0.4rem;
        }

        .admin-datatable {
            width: 100% !important;
            min-width: 900px;
            border-collapse: collapse !important;
        }

        .admin-datatable thead th {
            background: #fff;
            color: #334155;
            font-size: 0.84rem;
            font-weight: 600;
            text-transform: none !important;
            letter-spacing: 0 !important;
            border-bottom: 1px solid #dbe1ea;
            white-space: nowrap !important;
            padding: 1rem !important;
        }

        .admin-datatable tbody td {
            font-size: 0.94rem;
            color: #475569;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
            padding: 1rem !important;
        }

        .admin-datatable tbody tr:hover td {
            background: #fcfdff;
        }

        .dataTables_wrapper {
            padding: 1rem 1rem 0.85rem;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            float: none !important;
        }

        .dataTables_wrapper .table-toolbar {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.9rem;
        }

        .dataTables_wrapper .table-length {
            justify-self: start;
        }

        .dataTables_wrapper .table-search {
            justify-self: end;
            text-align: right;
        }

        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.86rem;
            font-weight: 500;
            color: #475569;
            margin: 0;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 0.45rem;
            background: #fff;
            color: #334155;
            font-size: 0.88rem;
            padding: 0.45rem 0.65rem;
            min-height: 2.25rem;
            margin-left: 0.35rem;
            box-shadow: none;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 210px;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #94a3b8;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.16);
        }

        .dataTables_wrapper .table-grid {
            border: 0;
            border-radius: 0;
            overflow: visible;
            background: #fff;
        }

        .dataTables_wrapper table.dataTable.no-footer {
            border-bottom: 1px solid #e2e8f0;
        }

        .dataTables_wrapper .table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-top: 0.8rem;
        }

        .dataTables_wrapper .dataTables_info {
            font-size: 0.84rem;
            color: #64748b;
            padding-top: 0.25rem;
        }

        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.25rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            min-width: 1.95rem;
            border: 1px solid #d1d5db !important;
            border-radius: 0.4rem;
            padding: 0.28rem 0.55rem !important;
            margin: 0 !important;
            line-height: 1.3;
            text-align: center;
            font-size: 0.82rem;
            color: #475569 !important;
            background: #fff !important;
            transition: all 0.15s ease;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            border-color: #94a3b8 !important;
            background: #f8fafc !important;
            color: #1e293b !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            border-color: #475569 !important;
            background: #475569 !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.45;
            cursor: not-allowed;
            background: #fff !important;
            color: #94a3b8 !important;
            border-color: #e2e8f0 !important;
        }

        .dataTables_wrapper .dataTables_processing {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: #fff;
            color: #334155;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        @media (max-width: 768px) {
            .dataTables_wrapper {
                padding: 0.75rem;
            }

            .admin-datatable {
                min-width: 700px;
            }

            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: left;
            }

            .dataTables_wrapper .table-toolbar {
                grid-template-columns: 1fr;
            }

            .dataTables_wrapper .table-search {
                justify-self: start;
            }

            .dataTables_wrapper .dataTables_paginate {
                justify-content: flex-start;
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

            const parseJsonLike = function (value, fallback) {
                if (Array.isArray(value)) {
                    return value;
                }

                if (typeof value === 'string') {
                    try {
                        return JSON.parse(value);
                    } catch (e) {
                        try {
                            const decoded = value
                                .replaceAll('&quot;', '"')
                                .replaceAll('&#34;', '"')
                                .replaceAll('&amp;', '&');
                            return JSON.parse(decoded);
                        } catch (err) {
                            return fallback;
                        }
                    }
                }

                return fallback;
            };

            const rawServerSide = $table.data('server-side');
            const isServerSide = !(rawServerSide === false || rawServerSide === 'false' || rawServerSide === 0 || rawServerSide === '0');
            const rawColumns = $table.attr('data-columns') ?? $table.data('columns');
            const rawOrder = $table.attr('data-order') ?? $table.data('order');
            let columnDefs = parseJsonLike(rawColumns, []);
            let orderBy = parseJsonLike(rawOrder, [[0, 'desc']]);
            const pageLength = $table.data('page-length') || 10;

            if (!Array.isArray(columnDefs) || !columnDefs.length) {
                columnDefs = Array.from(tableEl.querySelectorAll('thead th')).map(function (_, idx) {
                    return { data: idx, name: idx, orderable: true, searchable: true };
                });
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
                pagingType: 'simple_numbers',
                dom: "<'table-toolbar'<'table-length'l><'table-search'f>>" +
                     "<'table-grid'tr>" +
                     "<'table-footer'<'table-info'i><'table-paginate'p>>",
                language: {
                    search: 'Search:',
                    searchPlaceholder: 'Type to filter records',
                    lengthMenu: 'Show _MENU_ entries',
                    processing: '<span class="inline-flex items-center gap-2"><span class="inline-block w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>Loading...</span>',
                    emptyTable: 'No records available',
                    zeroRecords: 'No matching records found',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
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
