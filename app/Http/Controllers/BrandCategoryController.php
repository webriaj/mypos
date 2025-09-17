<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;

class BrandCategoryController extends Controller
{
    public function index()
    {
        $brands = Brand::latest()->get();
        $categories = Category::latest()->get();
        return view('settings.brand_category', compact('brands', 'categories'));
    }

    // ----- Brand CRUD -----
    public function storeBrand(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:brands,name']);
        Brand::create($request->only('name'));
        return redirect()->back()->with('success', 'Brand added successfully.');
    }

    public function updateBrand(Request $request, Brand $brand)
    {
        $request->validate(['name' => 'required|string|max:255|unique:brands,name,' . $brand->id]);
        $brand->update($request->only('name'));
        return redirect()->back()->with('success', 'Brand updated successfully.');
    }

    public function destroyBrand(Brand $brand)
    {
        $brand->delete();
        return redirect()->back()->with('success', 'Brand deleted successfully.');
    }

    // ----- Category CRUD -----
    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories,name']);
        Category::create($request->only('name'));
        return redirect()->back()->with('success', 'Category added successfully.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories,name,' . $category->id]);
        $category->update($request->only('name'));
        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
}
