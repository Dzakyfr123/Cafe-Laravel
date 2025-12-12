<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDetail extends Model
{
    use HasFactory;

    protected $table = "orders_details";

    protected $fillable = [
        "order_id",
        "product_id",
        "qty",
        "price",
    ];
}
