<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name', 'status'
    ];

    public function getCreatedAtAttribute($value)
    {
        return $value!='' ? date("Y-m-d H:i", strtotime($value)):$value;
    }
}
