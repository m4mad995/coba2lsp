<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request -> query('search');

        $categories = Category::when($search, function ($q, $search) {
            $q->where('name', 'like', "%{$search}%");
        })
        ->orderBy('id')
        ->get();
        return view('MasterCategory', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=> ['required', 'string', 'max:255', 'unique:categories' ],
        ], [], ['name' => 'Nama Kategori']);

        Category::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        $data = $request->validate([
            'name'=> ['required', 'string', 'max:255', 'unique:categories,name,'.$category->id ],
        ], [], ['name' => 'Nama Kategori']);

        $category->update($data);

        return back()->with('success', 'Kategori berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        if($category->items()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena memiliki item terkait');
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }
}
