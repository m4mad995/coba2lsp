<?php

namespace App\Http\Controllers;

use App\Models\item;
use Illuminate\Http\Request;
use App\Models\category;   

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $items = Item::with('category')
            ->when($search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($q, $categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->orderBy('id')
            ->get();
        $categories = category::orderBy('name')->get();
        return view('MasterItem', compact('items', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=> ['required', 'string', 'max:255'],
            'price'=> ['required', 'numeric', 'min:0'],
            'stock'=> ['required', 'integer', 'min:0'],
            'category_id'=> ['required', 'exists:categories,id'],
        ], [], [
            'name' => 'Nama Item',
            'price' => 'Harga Item',
            'stock' => 'Stok Item',
            'category_id' => 'Kategori Item'
        ]);

        Item::create($data);

        return back()->with('success', 'Item berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, item $item)
    {
        $data = $request->validate([
            'name'=> ['required', 'string', 'max:255'],
            'price'=> ['required', 'numeric', 'min:0'],
            'stock'=> ['required', 'integer', 'min:0'],
            'category_id'=> ['required', 'exists:categories,id'],
        ], [], [
            'name' => 'Nama Item',
            'price' => 'Harga Item',
            'stock' => 'Stok Item',
            'category_id' => 'Kategori Item'
        ]);

        $item->update($data);

        return back()->with('success', 'Item berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(item $item)
    {
        if($item->transaction_details()->exists()) {
            return back()->with('error', 'Item tidak dapat dihapus karena memiliki transaksi terkait');
        }

        $item->delete();
        
        return back()->with('success', 'Item berhasil dihapus');
    }
}
