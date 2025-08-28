<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderByDesc('id')->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create() { return redirect()->route('categories.index'); }
    public function edit(Category $category) { return redirect()->route('categories.index'); }

    public function modalCreate()
    {
        $category = new Category(['status' => true]);
        $html = view('categories._form', compact('category'))->render();
        return response()->json(['html'=>$html]);
    }

    public function modalEdit(Category $category)
    {
        $html = view('categories._form', compact('category'))->render();
        return response()->json(['html'=>$html]);
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create([
            'name'   => $request->name,
            'status' => $request->boolean('status'),
        ]);

        $row = view('categories._row', compact('category'))->render();
        return response()->json(['message'=>'Categoría creada','row'=>$row,'id'=>$category->id]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update([
            'name'   => $request->name,
            'status' => $request->boolean('status'),
        ]);

        $row = view('categories._row', compact('category'))->render();
        return response()->json(['message'=>'Categoría actualizada','row'=>$row,'id'=>$category->id]);
    }

    public function destroy(Category $category)
    {
        $id = $category->id;
        $category->delete();
        return response()->json(['message'=>'Categoría eliminada','id'=>$id]);
    }
}