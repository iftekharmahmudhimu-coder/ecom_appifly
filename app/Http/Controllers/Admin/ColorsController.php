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
            return DataTables::of(Color::query())
                ->addColumn('hex_display', function ($row) {
                    return '<div class="flex items-center gap-2"><div class="w-8 h-8 rounded border border-gray-300" style="background-color: ' . $row->hex_code . '"></div><span>' . $row->hex_code . '</span></div>';
                })
                ->addColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>'
                        : '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex gap-2">
                        <button type="button" onclick="editColor(' . $row->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i>Edit
                        </button>
                        <button type="button" onclick="deleteColor(' . $row->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fas fa-trash"></i>Delete
                        </button>
                    </div>';
                })
                ->rawColumns(['hex_display', 'is_active', 'action'])
                ->make(true);
        }

        return view('admin.colors.index', [
            'title' => 'Colors',
            'page_title' => 'Colors',
            'table_id' => 'colors-table',
            'url' => route('admin.colors.index'),
            'columns' => [
                ['data' => 'id', 'name' => 'id', 'visibility' => false, 'sortable' => false, 'th' => 'ID', 'width' => '5%'],
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'hex_display', 'name' => 'hex_code', 'th' => 'Hex Code', 'orderable' => false],
                ['data' => 'is_active', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
                ['data' => 'action', 'name' => 'action', 'th' => 'Actions', 'orderable' => false, 'searchable' => false, 'width' => '20%'],
            ],
            'order' => [[0, 'desc']],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Color $color)
    {
        return response()->json($color);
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

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Color updated successfully.']);
            }

            return redirect()->route('admin.colors.index')
                ->with('success', 'Color updated successfully.');
        } catch (\Throwable $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to update color.'], 500);
            }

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
            return response()->json(['success' => true, 'message' => 'Color deleted successfully.']);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete color.'], 500);
        }
    }
}
