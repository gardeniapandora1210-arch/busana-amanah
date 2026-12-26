<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Category; use Illuminate\Http\Request; use Illuminate\Support\Str;
class CategoryController extends Controller {
 public function index(){ $categories=Category::withCount('products')->get();return view('admin.categories.index',compact('categories')); }
 public function create(){ $category=new Category();return view('admin.categories.form',compact('category')); }
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:100','description'=>'nullable|string']);$d['slug']=Str::slug($d['name']);Category::create($d);return redirect()->route('admin.categories.index')->with('success','Kategori ditambahkan.');}
 public function edit(Category $category){return view('admin.categories.form',compact('category'));}
 public function update(Request $r,Category $category){$d=$r->validate(['name'=>'required|string|max:100','description'=>'nullable|string']);$d['slug']=Str::slug($d['name']);$category->update($d);return redirect()->route('admin.categories.index')->with('success','Kategori diperbarui.');}
 public function destroy(Category $category){if($category->products()->exists())return back()->with('error','Kategori masih memiliki produk.');$category->delete();return back()->with('success','Kategori dihapus.');}
}
