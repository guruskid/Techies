<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YearWrappedDelivery extends Model
{
    protected $fillable = ['user_id', 'year', 'sent_at'];

    protected $casts = [
        'year' => 'integer',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
