<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
    protected $fillable=['order_id','product_id','product_name','size','color','quantity','price','subtotal'];
    protected function casts(): array { return ['price'=>'integer','subtotal'=>'integer']; }
}
