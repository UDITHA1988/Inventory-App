<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemHistory extends Model
{
    protected $table = 'item_histories';

    protected $fillable = [
        'item_id',
        'action',
        'name',
        'quantity',
    ];
}
