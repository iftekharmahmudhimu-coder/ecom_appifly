<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ColorsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Color::query())
                ->addColumn('hex_display', function ($row) {
                    return '<div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded border border-gray-200" style="background-color: ' . $row->hex_code . '"></div>
                                <span class="font-mono uppercase text-xs">' . $row->hex_code . '</span>
                            </div>';
                })
                ->addColumn('is_active', function ($row) {
                    $status = $row->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                    $label = $row->is_active ? 'Active' : 'Inactive';
                    return '<span class="px-2 py-1 text-xs font-bold rounded-full ' . $status . '">' . $label . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex gap-2">
                        <button type="button" onclick="editColor(' . $row->id . ')" class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" onclick="deleteColor(' . $row->id . ', this)" class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>';
                })
                ->rawColumns(['hex_display', 'is_active', 'action'])
                ->make(true);
        }

        return view('admin.colors.index', [
            'title' => 'Colors',
            'page_title' => 'Color Management',
            'table_id' => 'colors-table',
            'url' => route('admin.colors.index'),
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Colors']
            ],
            'columns' => [
                ['data' => 'id', 'name' => 'id', 'visible' => false],
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'slug', 'name' => 'slug', 'th' => 'Slug'],
                ['data' => 'hex_display', 'name' => 'hex_code', 'th' => 'Hex Code'],
                ['data' => 'is_active', 'name' => 'is_active', 'th' => 'Status'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Actions', 'orderable' => false],
            ],
            'server_side' => true,
            'action_button' => ''
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:colors,name',
            'hex_code' => 'required|string|size:7',
        ]);

        Color::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'hex_code'  => $request->hex_code,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'Color created successfully.');
    }

    public function create()
    {
        return view('admin.colors.create');
    }

    public function show(Color $color)
    {
        return view('admin.colors.show', compact('color'));
    }

    public function edit(Color $color)
    {
        if (!(request()->expectsJson() || request()->ajax())) {
            return view('admin.colors.edit', compact('color'));
        }

        return response()->json($color);
    }

    public function update(Request $request, Color $color)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:colors,name,' . $color->id,
            'hex_code' => 'required|string|size:7',
        ]);

        $color->update([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'hex_code'  => $request->hex_code,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.colors.index')->with('success', 'Color updated successfully.');
    }

    public function destroy(Color $color)
    {
        $color->delete();
        return response()->json(['success' => true, 'message' => 'Color deleted successfully.']);
    }
}

