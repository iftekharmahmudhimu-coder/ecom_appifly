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
        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => 'SL', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'phone_code', 'name' => 'phone_code', 'th' => 'Phone Code'],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.countries.index', [
            'title' => 'Countries',
            'page_title' => 'Country List',
            'columns' => $columns,
            'url' => route('admin.countries.get_data'),
            'table_id' => 'countries_table',
            'server_side' => true,
            'action_button' => '<button type="button" onclick="openCountryModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus"></i><span>Add Country</span></button>',
        ]);
    }

    public function get_data(Request $request)
    {
        $countries = Country::query()->latest();

        return DataTables::of($countries)
            ->addIndexColumn()
            ->editColumn('phone_code', fn($country) => $country->phone_code ? '+' . $country->phone_code : '-')
            ->addColumn('status', function ($country) {
                return $country->is_active
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';
            })
            ->addColumn('action', function ($country) {
                return '
                <div class="flex items-center gap-2">
                    <button type="button" onclick="editCountry(' . $country->id . ')" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                        <i class="fas fa-pen"></i> Edit
                    </button>
                    <button type="button" onclick="deleteCountry(' . $country->id . ', this)" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
            'phone_code' => 'nullable|string|max:10',
        ]);

        $country = new Country();
        $country->name = $validated['name'];
        $country->phone_code = $this->normalizePhoneCode($validated['phone_code']);
        $country->is_active = $request->boolean('is_active', true);
        $country->save();

        return response()->json(['success' => true, 'message' => 'Country saved successfully!']);
    }

    public function edit(Country $country)
    {
        return response()->json($country);
    }

    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,' . $country->id,
            'phone_code' => 'nullable|string|max:10',
        ]);

        $country->update([
            'name' => $validated['name'],
            'phone_code' => $this->normalizePhoneCode($validated['phone_code']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json(['success' => true, 'message' => 'Country updated successfully!']);
    }

    public function destroy(Country $country)
    {
        $country->delete();
        return response()->json(['success' => true, 'message' => 'Country deleted!']);
    }

    private function normalizePhoneCode(?string $value): ?string
    {
        if (!$value) return null;
        return ltrim(preg_replace('/[^0-9]/', '', $value), '+');
    }
}

