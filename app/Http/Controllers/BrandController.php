<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderByDesc('id')->paginate(10);
        return view('brands.index', compact('brands'));
    }

    public function modalCreate()
    {
        $brand = new Brand(['status'=>'Activo']);
        $html = view('brands._form', compact('brand'))->render();
        return response()->json(['html'=>$html]);
    }

    public function modalEdit(Brand $brand)
    {
        $html = view('brands._form', compact('brand'))->render();
        return response()->json(['html'=>$html]);
    }

    public function store(BrandRequest $request)
    {
        $payload = [
            'name'   => $request->name,
            'status' => $request->status,
        ];
        if ($request->hasFile('image')) {
            $payload['image'] = file_get_contents($request->file('image')->getRealPath());
        }

        $brand = Brand::create($payload);

        $row = view('brands._row', compact('brand'))->render();
        return response()->json(['message'=>'Marca creada','row'=>$row,'id'=>$brand->id]);
    }

    public function update(BrandRequest $request, Brand $brand)
    {
        $payload = [
            'name'   => $request->name,
            'status' => $request->status,
        ];
        if ($request->hasFile('image')) {
            $payload['image'] = file_get_contents($request->file('image')->getRealPath());
        }

        $brand->update($payload);

        $row = view('brands._row', compact('brand'))->render();
        return response()->json(['message'=>'Marca actualizada','row'=>$row,'id'=>$brand->id]);
    }

    public function destroy(Brand $brand)
    {
        $id = $brand->id;
        $brand->delete();
        return response()->json(['message'=>'Marca eliminada','id'=>$id]);
    }
}