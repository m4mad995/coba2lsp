<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Stmt\Return_;

class item extends Model
{
    protected $fillable = [
        'name',
        'price',
        'stock'
    ];

    public function category() {
        return $this->belongsTo(category::class);
    }
    public function transaction_details() {
        return $this->hasMany(transactionDetail::class);
    }
}
