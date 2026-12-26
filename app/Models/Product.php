<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Product extends Model {
    protected $fillable=['category_id','name','slug','description','material','price','stock','sizes','colors','image','is_featured','is_active'];
    protected function casts(): array { return ['sizes'=>'array','colors'=>'array','is_featured'=>'boolean','is_active'=>'boolean','price'=>'integer']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
