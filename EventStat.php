<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventStat extends Model
{
    protected $fillable = [
        'event',
        'entity_id',
        'count',
    ];

    public $timestamps = false;
}
