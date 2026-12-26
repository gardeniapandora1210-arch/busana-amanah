<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\{Product,Customer,Order,CustomOrder};
class DashboardController extends Controller {
 public function index(){ $counts=['products'=>Product::count(),'customers'=>Customer::count(),'orders'=>Order::count(),'custom'=>CustomOrder::count()];$orders=Order::with('customer')->latest()->take(8)->get();return view('admin.dashboard',compact('counts','orders')); }
}
