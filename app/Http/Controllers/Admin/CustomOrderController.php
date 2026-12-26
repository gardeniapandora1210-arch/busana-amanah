<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\Request;
class CustomOrderController extends Controller {
 public function index(){ $custom=CustomOrder::latest()->paginate(20); return view('admin.custom-orders.index',compact('custom')); }
 public function update(Request $r, CustomOrder $customOrder){ $d=$r->validate(['status'=>'required|in:menunggu_konfirmasi,dikonfirmasi,diproses,selesai,dikirim,dibatalkan','estimated_price'=>'nullable|integer|min:0']); $customOrder->update($d); return back()->with('success','Pesanan jahit diperbarui.'); }
}
