<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Payment extends Model
{
    protected $primaryKey = "payment_id";

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class, 'payment_id');
    }
}
