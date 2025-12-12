<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = Shipping::paginate(10);
        return view('admin.shippings.index', compact('shippings'));
    }

    public function create()
    {
        return view('admin.shippings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'api_token' => 'nullable|string',
            'api_link' => 'nullable|url',
        ]);

        Shipping::create($request->all());

        return redirect()->route('shippings.index')
            ->with('success', 'Shipping created successfully.');
    }

    public function show(Shipping $shipping)
    {
        return view('admin.shippings.show', compact('shipping'));
    }

    public function edit(Shipping $shipping)
    {
        return view('admin.shippings.edit', compact('shipping'));
    }

    public function update(Request $request, Shipping $shipping)
    {
        $request->validate([
            'class' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'api_token' => 'nullable|string',
            'api_link' => 'nullable|url',
        ]);

        $shipping->update($request->all());

        return redirect()->route('shippings.index')
            ->with('success', 'Shipping updated successfully.');
    }

    public function destroy(Shipping $shipping)
    {
        $shipping->delete();

        return redirect()->route('shippings.index')
            ->with('success', 'Shipping deleted successfully.');
    }
}