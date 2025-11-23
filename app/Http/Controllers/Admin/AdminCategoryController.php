<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $categories = Category::with('parent')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('parent', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('name')
            ->paginate(10)
            ->appends($request->only('q'));

        return view('admin.categories.index', compact('categories', 'search'));
    }


    public function create()
    {
        $parents = Category::all();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        Category::create($request->only('name', 'parent_id'));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category Created');
    }

    public function edit($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $parents = Category::all();

        return view('admin.categories.edit', compact('category', 'parents'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $category = Category::withTrashed()->findOrFail($id);

        $category->update($request->only('name', 'parent_id'));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category Updated');
    }




    public function destroy($id)
    {
    $category = Category::withTrashed()->findOrFail($id);

    Category::where('parent_id', $id)->update(['parent_id' => null]);

    $category->delete();

    return redirect()->route('admin.categories.index')
        ->with('success', 'Category Deleted');
    }
}
