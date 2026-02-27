<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cms extends Model
{
      protected $fillable = [
        'page','section','identifier','role','block','type',
        'content','media','sort_order','is_active'
    ];

    // protected $casts = [
    //     'content' => 'array',   
    //     'is_active' => 'boolean',
    // ];
}
