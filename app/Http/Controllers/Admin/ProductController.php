<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\{Product,Category}; use Illuminate\Http\Request; use Illuminate\Support\Str; use Illuminate\Validation\Rule;
class ProductController extends Controller {
 public function index(){ $products=Product::with('category')->latest()->paginate(15);return view('admin.products.index',compact('products')); }
 public function create(){ $product=new Product();$categories=Category::all();return view('admin.products.form',compact('product','categories')); }
 public function store(Request $r){$d=$this->validateData($r);$d['slug']=Str::slug($d['name']).'-'.Str::lower(Str::random(4));if($r->hasFile('image'))$d['image']=$r->file('image')->store('products','public');Product::create($d);return redirect()->route('admin.products.index')->with('success','Produk ditambahkan.');}
 public function edit(Product $product){$categories=Category::all();return view('admin.products.form',compact('product','categories'));}
 public function update(Request $r,Product $product){$d=$this->validateData($r);if($r->hasFile('image'))$d['image']=$r->file('image')->store('products','public');$d['slug']=Str::slug($d['name']).'-'.$product->id;$product->update($d);return redirect()->route('admin.products.index')->with('success','Produk diperbarui.');}
 public function destroy(Product $product){$product->delete();return back()->with('success','Produk dihapus.');}
 private function validateData(Request $r):array{$d=$r->validate(['category_id'=>'required|exists:categories,id','name'=>'required|string|max:150','description'=>'required|string','material'=>'nullable|string|max:100','price'=>'required|integer|min:0','stock'=>'required|integer|min:0','sizes'=>'nullable|string','colors'=>'nullable|string','image'=>'nullable|image|max:2048','is_featured'=>'nullable|boolean','is_active'=>'nullable|boolean']);$d['sizes']=array_values(array_filter(array_map('trim',explode(',',(string)$r->input('sizes')))));$d['colors']=array_values(array_filter(array_map('trim',explode(',',(string)$r->input('colors')))));$d['is_featured']=$r->boolean('is_featured');$d['is_active']=$r->boolean('is_active');return $d;}
}
