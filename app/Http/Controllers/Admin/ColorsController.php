<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ColorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Color::query()->active())
                ->addColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="text-green-600 font-semibold">Active</span>'
                        : '<span class="text-red-600 font-semibold">Inactive</span>';
                })
                ->rawColumns(['is_active'])
                ->make(true);
        }

        return view('admin.colors.index', [
            'title' => 'Colors',
            'page_title' => 'Colors',
            'table_id' => 'colors-table',
            'url' => route('admin.colors.index'),
            'columns' => [
                ['data' => 'id', 'name' => 'id', 'th' => 'ID'],
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'hex_code', 'name' => 'hex_code', 'th' => 'Hex Code'],
                ['data' => 'is_active', 'name' => 'is_active', 'th' => 'Status'],
            ],
            'order' => [[0, 'desc']],
        ]);
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'hex_code' => 'required|string|max:7',
                'is_active' => 'boolean',
            ]);

            Color::create([
                'name' => $request->name,
                'hex_code' => $request->hex_code,
                'is_active' => $request->boolean('is_active'),
            ]);

            return redirect()->back()
                ->with('success', 'Color added successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add color.');
        }
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, Color $color)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'hex_code' => 'required|string|max:7',
                'is_active' => 'boolean',
            ]);

            $color->update($validated);

            return redirect()->route('admin.colors.index')
                ->with('success', 'Color updated successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update color.');
        }
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Color $color)
    {
        try {
            $color->delete();

            return redirect()->route('admin.colors.index')
                ->with('success', 'Color deleted successfully.');
        } catch (\Throwable $e) {

            return redirect()->back()
                ->with('error', 'Failed to delete color.');
        }
    }
}
