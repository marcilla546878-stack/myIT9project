<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';
    protected $fillable = ['user_id','total','status'];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }
}

class OrderItem extends Model
{
    protected $primaryKey = 'item_id';
    protected $fillable = ['order_id','user_id','product_id','quantity','status'];

    public function product() { return $this->belongsTo(Product::class, 'product_id','product_id'); }
    public function order() { return $this->belongsTo(Order::class, 'order_id','order_id'); }
}
