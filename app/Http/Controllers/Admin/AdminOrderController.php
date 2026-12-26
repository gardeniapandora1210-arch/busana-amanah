<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Order; use App\Models\CustomOrder; use Illuminate\Http\Request;
class AdminOrderController extends Controller {
 public function index(){ $orders=Order::with('customer')->latest()->paginate(20);$custom=CustomOrder::latest()->paginate(10,['*'],'custom_page');return view('admin.orders.index',compact('orders','custom')); }
 public function show(Order $order){$order->load('customer','items');return view('admin.orders.show',compact('order'));}
 public function update(Request $r,Order $order){$d=$r->validate(['status'=>'required|in:menunggu_konfirmasi,dikonfirmasi,diproses,selesai,dikirim,dibatalkan','payment_status'=>'required|in:belum_dibayar,menunggu_verifikasi,lunas']);$order->update($d);return back()->with('success','Pesanan diperbarui.');}
 public function export(){ $rows=Order::with('customer')->latest()->get();$callback=function()use($rows){$out=fopen('php://output','w');fputcsv($out,['Kode','Pelanggan','WhatsApp','Total','Status','Pembayaran','Tanggal']);foreach($rows as $o)fputcsv($out,[$o->code,$o->customer->name,$o->customer->phone,$o->total,$o->status,$o->payment_status,$o->created_at]);fclose($out);};return response()->streamDownload($callback,'laporan-pesanan.csv',['Content-Type'=>'text/csv']);}
}
