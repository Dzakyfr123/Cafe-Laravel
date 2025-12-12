<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = "orders";

    protected $fillable = [
        "invoice",
        "customer_id",
        "user_id",
        "total",
    ];

    public function customer(){
        return $this->belongsTo(Customer::class);
    }

}
