<?php

namespace App\Http\Controllers;

use App\Models\ShoppingCart;
use App\Http\Requests\StoreShoppingCartRequest;
use App\Http\Requests\UpdateShoppingCartRequest;
use App\Models\item;
use App\Models\category;
use Illuminate\Http\Request;

class ShoppingCartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = item::orderBy('id')->get();
        $categories = category::orderBy('name')->get();
        // data utk catalog (alpine)
        $catalog = $items->map(fn ($i) => [
            'id'=>$i->id,
            'name'=>$i->name,
            'price'=>$i->price,
            'stock'=>$i->stock,
            'category_id'=>$i->category_id,
            'checked'=>false,
        ])->values()->all();

            return view('ShoppingCart', compact('categories', 'catalog'));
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
    public function store(StoreShoppingCartRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ShoppingCart $shoppingCart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShoppingCart $shoppingCart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShoppingCartRequest $request, ShoppingCart $shoppingCart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ShoppingCart $shoppingCart)
    {
        //
    }
}
