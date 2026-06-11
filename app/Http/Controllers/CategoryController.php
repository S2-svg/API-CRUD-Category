<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    //UI Part
    public function index()
    {
        $categories = CategoryModel::orderBy('id', 'desc')->get();
        return view('categories.list_category', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        CategoryModel::create([
            'name' => $request->name,
            'dec' => $request->dec,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('category.index');
    }

    public function show($id)
    {
        $category = CategoryModel::findOrFail($id);
        return view('categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = CategoryModel::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = CategoryModel::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'dec' => $request->dec,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('category.index');
    }

    public function destroy($id)
    {
        $category = CategoryModel::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index');
    }
}
