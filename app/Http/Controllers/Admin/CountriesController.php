<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CountriesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => 'SL', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'phone_code', 'name' => 'phone_code', 'th' => 'Phone Code'],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.countries.index', [
            'title' => 'Countries',
            'page_title' => 'Country List',
            'breadcrumb' => [
                ['title' => 'Locations'],
                ['title' => 'Countries'],
            ],
            'columns' => $columns,
            'url' => route('admin.countries.get_data'),
            'table_id' => 'countries_table',
            'server_side' => true,
            'order' => [[1, 'asc']],
            'action_button' => '<button type="button" id="addCountryBtn" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus"></i><span>Add Country</span></button>',
        ]);
    }

    public function get_data(Request $request)
    {
        $countries = Country::query()->latest();

        return DataTables::of($countries)
            ->addIndexColumn()
            ->editColumn('phone_code', function (Country $country) {
                return $country->phone_code ? '+' . $country->phone_code : '-';
            })
            ->addColumn('action', function (Country $country) {
                return '<div class="flex items-center gap-2">
                    <button type="button" onclick="editCountry(' . $country->id . ')" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100" title="Edit">
                        <i class="fas fa-pen"></i><span>Edit</span>
                    </button>
                    <button type="button" onclick="deleteCountry(' . $country->id . ', this)" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100" title="Delete">
                        <i class="fas fa-trash"></i><span>Delete</span>
                    </button>
                </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit(Country $country, Request $request)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id' => $country->id,
                'name' => $country->name,
                'phone_code' => $country->phone_code,
                'is_active' => (bool) $country->is_active,
            ]);
        }

        return redirect()->route('admin.countries.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:countries,name'],
            'phone_code' => ['nullable', 'string', 'max:10'],
        ]);

        $validated['phone_code'] = $this->normalizePhoneCode($validated['phone_code'] ?? null);
        $validated['is_active'] = $request->boolean('is_active', true);

        Country::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Country created successfully.']);
        }

        return redirect()->route('admin.countries.index')->with('success', 'Country created successfully.');
    }

    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:countries,name,' . $country->id],
            'phone_code' => ['nullable', 'string', 'max:10'],
        ]);

        $validated['phone_code'] = $this->normalizePhoneCode($validated['phone_code'] ?? null);
        $validated['is_active'] = $request->boolean('is_active', true);

        $country->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Country updated successfully.']);
        }

        return redirect()->route('admin.countries.index')->with('success', 'Country updated successfully.');
    }

    public function destroy(Request $request, Country $country)
    {
        $country->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Country deleted successfully.']);
        }

        return redirect()->route('admin.countries.index')->with('success', 'Country deleted successfully.');
    }

    private function normalizePhoneCode(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $normalized = trim($value);
        $normalized = ltrim($normalized, '+');
        $normalized = preg_replace('/[^0-9]/', '', $normalized);

        return $normalized === '' ? null : $normalized;
    }
}
