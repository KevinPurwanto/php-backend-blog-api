<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
  public function index() {
    return CategoryResource::collection(Category::latest()->paginate(10));
  }

  public function store(Request $r) {
    $data = $r->validate(['name'=>'required|string|unique:categories,name']);
    $cat = Category::create(['name'=>$data['name'], 'slug'=>Str::slug($data['name'])]);
    return new CategoryResource($cat);
  }

  public function show(Category $category) { return new CategoryResource($category); }

  public function update(Request $r, Category $category) {
    $data = $r->validate(['name'=>'required|string|unique:categories,name,'.$category->id]);
    $category->update(['name'=>$data['name'], 'slug'=>Str::slug($data['name'])]);
    return new CategoryResource($category);
  }

  public function destroy(Category $category) {
    $category->delete();
    return response()->json(['message'=>'deleted']);
  }
}