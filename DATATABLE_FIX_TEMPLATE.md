# Complete DataTable Fix - Template

## Fixed Pattern for All Index Views

Replace the entire `x-admin-datatable` section with:

```blade
<x-admin-datatable title="{{ $title ?? 'List' }}" :id="$table_id"
    data-url="{{ $url }}"
    data-columns="{{ htmlspecialchars(json_encode($columns), ENT_QUOTES, 'UTF-8') }}"
    data-order="{{ htmlspecialchars(json_encode($order ?? [[0, 'desc']]), ENT_QUOTES, 'UTF-8') }}"
>
    <thead class="bg-gray-50">
        <tr>
            @foreach($columns as $column)
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                    {{ $column['th'] ?? ucfirst($column['data'] ?? '') }}
                </th>
            @endforeach
        </tr>
    </thead>
</x-admin-datatable>
```

No closing `</x-admin-datatable>` needed separately - it closes the component.

## What This Does

1. Uses data attributes instead of inline scripts
2. The admin-datatable component handles all jQuery/DataTables initialization
3. Automatically parses JSON from data attributes
4. Handles errors gracefully with console logging
5. Works with serverSide pagination and AJAX

## Controllers Must Pass

```php
return view('admin.items.index', [
    'title' => 'Items',
    'page_title' => 'Items Management',
    'table_id' => 'items-table',  // IMPORTANT: unique ID
    'url' => route('admin.items.index'),  // AJAX endpoint
    'columns' => [
        ['data' => 'id', 'name' => 'id', 'th' => 'ID'],
        ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
        ['data' => 'status', 'name' => 'status', 'th' => 'Status'],
    ],
    'order' => [[0, 'desc']],
]);
```

## Controller AJAX Handler

```php
public function index(Request $request)
{
    if ($request->ajax()) {
        return DataTables::of(YourModel::query())
            ->addColumn('status', function ($row) {
                return $row->is_active ? 'Active' : 'Inactive';
            })
            ->make(true);
    }

    return view('admin.your-model.index', [
        // ... data passed above
    ]);
}
```

## Files to Update

- [x] resources/views/admin/colors/index.blade.php
- [ ] resources/views/admin/brands/index.blade.php
- [ ] resources/views/admin/sizes/index.blade.php
- [ ] resources/views/admin/units/index.blade.php
- [ ] resources/views/admin/categories/index.blade.php
- [ ] resources/views/admin/sub_categories/index.blade.php
- [ ] resources/views/admin/products/index.blade.php
- [ ] resources/views/admin/orders/index.blade.php
- [ ] resources/views/admin/users/index.blade.php
- [ ] resources/views/admin/sellers/index.blade.php
