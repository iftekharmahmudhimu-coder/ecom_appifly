<x-admin-layout :breadcrumb="$breadcrumb ?? []">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">{{ $header_title ?? '' }}</h1>
                @if(isset($action_button))
                    <div>{!! $action_button !!}</div>
                @endif
            </div>

            <!-- Card Container -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <!-- DataTable -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="{{ $table_id ?? 'data-table' }}">
                            <thead>
                                <tr>
                                    @foreach($columns as $column)
                                        @if(!isset($column['visible']) || $column['visible'] !== false)
                                            <th data-data="{{ $column['data'] ?? '' }}">
                                                {{ $column['th'] ?? ucfirst($column['data'] ?? '') }}
                                            </th>
                                        @endif
                                    @endforeach
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    $(document).ready(function() {
        let columns = @json($columns);
        let dtColumns = columns.filter(col => !col.visible || col.visible !== false);
        
        $('#{{ $table_id ?? 'data-table' }}').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ $url ?? '' }}',
            columns: dtColumns,
            order: @json($order ?? [[0, 'desc']]),
            pageLength: @json($page_length ?? 10),
            lengthMenu: @json($length_menu ?? [[10, 25, 50, 100], [10, 25, 50, 100]]),
            language: {
                processing: '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...'
            }
        });
    });
    </script>
    @endpush
</x-admin-layout>
