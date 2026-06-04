<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getGrandTotal(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->product->price * $item->qty;
        }
        return $total;
    }

    public function getTotalItemCount(): int
    {
        return $this->items->sum('qty');
    }
}
