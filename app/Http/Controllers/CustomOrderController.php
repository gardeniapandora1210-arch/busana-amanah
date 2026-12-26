<?php
namespace App\Http\Controllers;
use App\Models\CustomOrder; use Illuminate\Http\Request; use Illuminate\Support\Str;
class CustomOrderController extends Controller {
 public function create(){return view('store.custom');}
 public function store(Request $r){$d=$r->validate(['customer_name'=>'required|string|max:120','phone'=>'required|string|max:30','garment_type'=>'required|string|max:100','model_description'=>'required|string|max:1500','material'=>'nullable|string|max:100','chest'=>'nullable|numeric|min:1|max:300','waist'=>'nullable|numeric|min:1|max:300','hips'=>'nullable|numeric|min:1|max:300','shoulder'=>'nullable|numeric|min:1|max:150','sleeve'=>'nullable|numeric|min:1|max:200','length'=>'nullable|numeric|min:1|max:300','notes'=>'nullable|string|max:1000','reference_image'=>'nullable|image|max:2048']);if($r->hasFile('reference_image'))$d['reference_image']=$r->file('reference_image')->store('custom-references','public');$d['code']='CUS-'.strtoupper(Str::random(8));$custom=CustomOrder::create($d);return back()->with('success','Permintaan jahit terkirim. Kode: '.$custom->code.'. Admin akan menghubungi untuk konfirmasi harga.');}
}
