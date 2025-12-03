<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'product_price',
        'product_desc',
        'product_image',
        'category',
        'status',
        'quantity'
    ];
    protected $primaryKey = 'product_id';

    public function getRouteKeyName()
    {
        return 'product_id';
    }
}
