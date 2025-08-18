<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table = 'history';
    protected $fillable = [
        'user_id',
        'type',
        'data',
        'amount',
        'response'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
