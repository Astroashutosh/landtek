<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class CmsBlock extends Model
{
    protected $fillable = [
        'page','section','identifier','role','block','type',
        'content','media','sort_order','is_active'
    ];
}
