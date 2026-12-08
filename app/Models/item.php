<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class item extends Model
{
    protected $fillable = [
        'name',
        'price',
        'stock',
        'category_id'
    ];

    public function category() {
        return $this->belongsTo(category::class);
    }
    public function transaction_details() {
        return $this->hasMany(transactionDetail::class);
    }
}
