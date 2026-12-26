<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $fillable=['customer_id','code','address','notes','subtotal','total','status','payment_method','payment_status'];
    protected function casts(): array { return ['subtotal'=>'integer','total'=>'integer']; }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function items(){ return $this->hasMany(OrderItem::class); }
}
