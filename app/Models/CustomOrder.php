<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CustomOrder extends Model {
    protected $fillable=['code','customer_name','phone','garment_type','model_description','material','chest','waist','hips','shoulder','sleeve','length','notes','reference_image','estimated_price','status'];
    protected function casts(): array { return ['estimated_price'=>'integer']; }
}
