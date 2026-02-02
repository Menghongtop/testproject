<?php

namespace App\Models;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;



use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
   public function product()
{
    return $this->belongsTo(Product::class);
}

}
