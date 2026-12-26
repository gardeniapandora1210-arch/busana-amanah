<?php
namespace App\Http\Controllers;
use App\Models\Product; use Illuminate\Http\Request;
class CartController extends Controller {
 public function index(){ $cart=session('cart',[]); $total=collect($cart)->sum(fn($x)=>$x['price']*$x['quantity']); return view('store.cart',compact('cart','total')); }
 public function add(Request $r,Product $product){$data=$r->validate(['size'=>'nullable|string|max:30','color'=>'nullable|string|max:30','quantity'=>'required|integer|min:1|max:20']); if(!$product->is_active||$product->stock<$data['quantity']) return back()->with('error','Stok tidak mencukupi.'); $key=$product->id.'-'.($data['size']??'-').'-'.($data['color']??'-'); $cart=session('cart',[]); $qty=($cart[$key]['quantity']??0)+$data['quantity']; if($qty>$product->stock)return back()->with('error','Jumlah melebihi stok.'); $cart[$key]=['product_id'=>$product->id,'name'=>$product->name,'price'=>$product->price,'quantity'=>$qty,'size'=>$data['size']??'','color'=>$data['color']??'']; session(['cart'=>$cart]); return redirect()->route('cart.index')->with('success','Produk ditambahkan ke keranjang.');}
 public function update(Request $r,string $key){$data=$r->validate(['quantity'=>'required|integer|min:1|max:20']);$cart=session('cart',[]);if(isset($cart[$key])){$p=Product::find($cart[$key]['product_id']);if(!$p||$data['quantity']>$p->stock)return back()->with('error','Stok tidak mencukupi.');$cart[$key]['quantity']=$data['quantity'];session(['cart'=>$cart]);}return back();}
 public function remove(string $key){$cart=session('cart',[]);unset($cart[$key]);session(['cart'=>$cart]);return back()->with('success','Produk dihapus.');}
}
