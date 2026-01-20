<?php 

namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model; 

class Product extends Model 
{
    use HasFactory; 
    
    protected $fillable = [ 
        'category_id', 
        'name', 
        'slug', 
        'description', 
        'price', 
        'stock', 
        'weight', 
        'images', 
        'variants',
    ]; 
    
    protected $casts = [ 
        'images' => 'array', 
        'variants' => 'array', 
    ]; 
    
    public function category() 
    { 
        return $this->belongsTo(Category::class); 
    } 
}