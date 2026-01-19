<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        return view('admin.orders.index');
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        return view('admin.orders.create');
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified order.
     */
    public function show(string $id)
    {
        return view('admin.orders.show');
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(string $id)
    {
        return view('admin.orders.edit');
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
